import Swal from "sweetalert2";
import { notifyAuthRequired } from "../../utils/auth-notification";

export default (
    isAuthenticated: boolean,
    isLiked: boolean,
    requestUrl: string,
    csrfToken: string,
    initialLikeCount: number,
) => {
    return {
        liked: isLiked,
        likes: initialLikeCount,
        isProcessing: false,

        async toggle() {
            if (!isAuthenticated) {
                notifyAuthRequired();
                return;
            }

            // Ignore more clicks while processing.
            if (this.isProcessing) {
                return;
            }

            // Optimistically toggle the liked state
            this.liked = !this.liked;
            this.likes += this.liked ? 1 : -1;
            this.isProcessing = true;

            try {
                const response = await fetch(requestUrl, {
                    method: "POST",
                    headers: {
                        Accept: "application/json",
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({ liked: this.liked }),
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    console.error("Error liking post:", errorData);

                    const errorMessage =
                        response.status === 401
                            ? "You must be logged in to like the post"
                            : errorData.message;

                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: errorMessage,
                    });

                    // Revert the optimistic update if the request failed
                    this.liked = !this.liked;
                    this.likes += this.liked ? 1 : -1;

                    return;
                }

                const result: { liked: boolean; likes_count: number } =
                    await response.json();

                this.liked = result.liked;
                this.likes = result.likes_count;
            } catch (err) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Unexpected error occurred during liking the post",
                });

                // Revert the optimistic update if the request failed
                this.liked = !this.liked;
                this.likes += this.liked ? 1 : -1;
            } finally {
                this.isProcessing = false;
            }
        },
    };
};
