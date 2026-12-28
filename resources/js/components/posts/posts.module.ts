import type AlpineType from "alpinejs";
import savePostComponent from "./save-post.component";
import likePostComponent from "./like-post.component";

export const PostsModule = (Alpine: typeof AlpineType) => {
    // Load all post-related Alpine components
    Alpine.data("savePost", savePostComponent);
    Alpine.data("likePost", likePostComponent);
};
