import gulp from "gulp";

import { path } from "./gulp/config/path.js";
import { plugins } from "./gulp/config/plugins.js";

global.app = {
    isBuild: process.argv.includes("--build"),
    isDev: !process.argv.includes("--build"),
    path: path,
    gulp: gulp,
    plugins: plugins,
};

import { copy } from "./gulp/tasks/copy.js";
import { scss, normalize, copyCssLibs } from "./gulp/tasks/scss.js";
import { js, copyJsLibs } from "./gulp/tasks/js.js";
import { images, favicon } from "./gulp/tasks/images.js";
import {
    otf2ttf,
    ttfToWoff,
    copyWoff,
    fontsStyle,
} from "./gulp/tasks/fonts.js";
// import { svgSpriteTask } from "./gulp/tasks/svg.js";

function watcher() {
    gulp.watch(path.watch.files, copy);
    gulp.watch(path.watch.scss, scss);
    gulp.watch(path.watch.normalize, normalize);
    gulp.watch(path.watch.js, js);
    gulp.watch(path.watch.images, images);
    gulp.watch(path.watch.fonts, fonts);
    // gulp.watch(path.watch.svgIcons, svgSpriteTask);
}

const fonts = gulp.series(otf2ttf, ttfToWoff, copyWoff, fontsStyle);

const mainTasks = gulp.series(
    fonts,
    // svgSpriteTask,
    gulp.parallel(copy, copyCssLibs, copyJsLibs, normalize, scss, favicon, js, images)
);

const dev = gulp.series(mainTasks, watcher);
const build = gulp.series(mainTasks);

export { dev };
export { build };

gulp.task("default", dev);
