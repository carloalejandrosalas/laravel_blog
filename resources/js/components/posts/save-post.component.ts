import Swal from "sweetalert2";
import { notifyAuthRequired } from "../../utils/auth-notification";

export default (
    isAuthenticated: boolean,
    isSaved: boolean,
    requestUrl: string,
    csrfToken: string,
) => {
    return {
        isSaved,

        async toggle() {
            /**
             * If the user is not authenticated, show the authentication required modal
             * and exit the function early.
             */
            if (!isAuthenticated) {
                notifyAuthRequired();
                return;
            }

            // Optimistically toggle the saved state
            this.isSaved = !this.isSaved;

            try {
                const response = await fetch(requestUrl, {
                    method: "POST",
                    headers: {
                        Accept: "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                });

                if (!response.ok) {
                    const errorMessage =
                        response.status === 401
                            ? "Please login to save posts."
                            : "An error occurred while saving the post.";

                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: errorMessage,
                    });

                    // Revert the optimistic update if the request failed
                    this.isSaved = !this.isSaved;
                    return;
                }
            } catch (error) {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Could not update the saved post. Please try again.",
                });

                console.error("Failed to update saved post:", error);

                // Revert the optimistic update if the request failed
                this.isSaved = !this.isSaved;
            }
        },
    };
};
