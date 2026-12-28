import { Modal } from "bootstrap";

/**
 * Notify the user that authentication is required by showing the account required modal.
 */
const accountRequiredModal = document.getElementById("accountRequiredModal");

export const notifyAuthRequired = () => {
    if (accountRequiredModal) {
        const modal = Modal.getOrCreateInstance(accountRequiredModal);
        modal.show();
    }
};

export const closeAuthRequired = () => {
    if (accountRequiredModal) {
        const modal = Modal.getInstance(accountRequiredModal);
        if (modal) {
            modal.hide();
        }
    }
};
