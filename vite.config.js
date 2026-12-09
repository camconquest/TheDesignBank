import { defineConfig } from "vite";
import { resolve } from "path";
import { readdirSync } from "fs";

export default defineConfig({
	base: "./",
	plugins: [
		{
			name: "watch-all-css",
			buildStart() {
				const stylesDir = resolve(__dirname, "exercise-theme/styles");
				for (const file of readdirSync(stylesDir)) {
					if (file.endsWith(".css")) {
						this.addWatchFile(resolve(stylesDir, file));
					}
				}
			}
		},
		{
			name: "ignore-theme-assets",
			enforce: "pre",
			resolveId(source) {
				if (source.startsWith("../assets/")) {
					return { id: source, external: true };
				}
			}
		}
	],
	build: {
		outDir: "exercise-theme/dist",
		emptyOutDir: true,
		watch: {
			chokidar: {
				usePolling: true,
				interval: 150
			}
		},

		rollupOptions: {
			input: resolve(__dirname, "exercise-theme/styles/main.css"),
			output: {
				assetFileNames: "main.min.css"
			}
		}
	}
});
