'use client';
import { cn } from "../lib/cn.js";
import { generateQrMatrix } from "../lib/qrcode-engine.js";
import { Button } from "./Button.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/QrCode.tsx
var QrCode = React$1.forwardRef(({ value, size = 180, level = "M", color = "#000000", background = "#ffffff", margin = 2, label, downloadable = false, copyable = false, className, ...props }, ref) => {
	const svgRef = React$1.useRef(null);
	const [copied, setCopied] = React$1.useState(false);
	const [copyStatus, setCopyStatus] = React$1.useState("");
	const copyTimerRef = React$1.useRef(null);
	const hasValue = Boolean(value && value.trim() !== "");
	React$1.useEffect(() => {
		return () => {
			if (copyTimerRef.current !== null && typeof window !== "undefined") window.clearTimeout(copyTimerRef.current);
		};
	}, []);
	const matrix = React$1.useMemo(() => hasValue ? generateQrMatrix(value, level) : [], [
		hasValue,
		level,
		value
	]);
	const count = matrix.length;
	const totalSize = count > 0 ? count + margin * 2 : 0;
	const pathData = React$1.useMemo(() => {
		if (count === 0) return "";
		const segments = [];
		for (let r = 0; r < count; r++) for (let c = 0; c < count; c++) if (matrix[r][c]) segments.push(`M${c + margin},${r + margin}h1v1h-1z`);
		return segments.join("");
	}, [
		count,
		margin,
		matrix
	]);
	const handleDownloadSvg = () => {
		const el = svgRef.current;
		if (!el || typeof URL === "undefined") return;
		const xml = new XMLSerializer().serializeToString(el);
		const blob = new Blob([xml], { type: "image/svg+xml;charset=utf-8" });
		const url = URL.createObjectURL(blob);
		const a = document.createElement("a");
		a.href = url;
		a.download = "qrcode.svg";
		document.body.appendChild(a);
		a.click();
		document.body.removeChild(a);
		URL.revokeObjectURL(url);
	};
	const handleDownloadPng = () => {
		const el = svgRef.current;
		if (!el || typeof URL === "undefined" || typeof Image === "undefined") return;
		const xml = new XMLSerializer().serializeToString(el);
		const pngSize = Math.max(300, size * 2);
		const blob = new Blob([xml], { type: "image/svg+xml;charset=utf-8" });
		const url = URL.createObjectURL(blob);
		const img = new Image();
		img.onload = () => {
			const canvas = document.createElement("canvas");
			canvas.width = pngSize;
			canvas.height = pngSize;
			const ctx = canvas.getContext("2d");
			if (ctx) {
				ctx.drawImage(img, 0, 0, pngSize, pngSize);
				const pngUrl = canvas.toDataURL("image/png");
				const a = document.createElement("a");
				a.href = pngUrl;
				a.download = "qrcode.png";
				document.body.appendChild(a);
				a.click();
				document.body.removeChild(a);
			}
			URL.revokeObjectURL(url);
		};
		img.src = url;
	};
	const handleCopy = () => {
		if (!value || typeof navigator === "undefined" || !navigator.clipboard) return;
		navigator.clipboard.writeText(value).then(() => {
			setCopied(true);
			setCopyStatus("Copied!");
			if (copyTimerRef.current !== null) window.clearTimeout(copyTimerRef.current);
			copyTimerRef.current = window.setTimeout(() => {
				setCopied(false);
				setCopyStatus("");
			}, 2e3);
		}).catch(() => {});
	};
	return /* @__PURE__ */ jsxs("div", {
		ref,
		className: cn("vibe-qrcode inline-flex flex-col items-center justify-center p-3 bg-white text-neutral-900 border border-neutral-200/80 shadow-xs transition-all select-none", className),
		...props,
		children: [
			/* @__PURE__ */ jsx("div", {
				className: "flex items-center justify-center overflow-hidden rounded-xl bg-white",
				style: {
					width: `${size}px`,
					height: `${size}px`
				},
				children: hasValue ? /* @__PURE__ */ jsxs("svg", {
					ref: svgRef,
					xmlns: "http://www.w3.org/2000/svg",
					role: "img",
					"aria-label": typeof label === "string" ? label : `QR code for ${value}`,
					viewBox: `0 0 ${totalSize} ${totalSize}`,
					width: size,
					height: size,
					shapeRendering: "crispEdges",
					className: "max-w-full h-auto block",
					children: [background !== "transparent" ? /* @__PURE__ */ jsx("rect", {
						width: totalSize,
						height: totalSize,
						fill: background
					}) : null, /* @__PURE__ */ jsx("path", {
						d: pathData,
						fill: color
					})]
				}) : /* @__PURE__ */ jsx("div", {
					className: "flex items-center justify-center size-full text-muted-foreground animate-pulse",
					children: /* @__PURE__ */ jsxs("svg", {
						className: "size-8 opacity-20",
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: "1.5",
						strokeLinecap: "round",
						strokeLinejoin: "round",
						"aria-hidden": "true",
						children: [/* @__PURE__ */ jsx("rect", {
							width: "18",
							height: "18",
							x: "3",
							y: "3",
							rx: "3"
						}), /* @__PURE__ */ jsx("path", { d: "M7 7h.01M17 7h.01M7 17h.01M17 17h.01" })]
					})
				})
			}),
			label ? /* @__PURE__ */ jsx("p", {
				className: "mt-2.5 text-xs font-medium text-neutral-600 text-center leading-tight",
				style: { maxWidth: `${size + 20}px` },
				children: label
			}) : null,
			(downloadable || copyable) && hasValue ? /* @__PURE__ */ jsxs("div", {
				className: "mt-3 pt-2.5 border-t border-neutral-100 flex flex-wrap items-center justify-center gap-1.5 w-full",
				children: [downloadable ? /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsxs(Button, {
					type: "button",
					size: "xs",
					variant: "secondary",
					onClick: handleDownloadPng,
					title: "Download PNG",
					"aria-label": "Download PNG",
					className: "h-auto gap-1 px-2 py-1 rounded-md text-[11px] font-medium bg-transparent border-transparent shadow-none text-neutral-600 hover:text-neutral-900 hover:bg-neutral-100",
					children: [/* @__PURE__ */ jsx("svg", {
						className: "size-3.5",
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: "1.5",
						strokeLinecap: "round",
						strokeLinejoin: "round",
						"aria-hidden": "true",
						children: /* @__PURE__ */ jsx("path", { d: "M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" })
					}), /* @__PURE__ */ jsx("span", { children: "PNG" })]
				}), /* @__PURE__ */ jsxs(Button, {
					type: "button",
					size: "xs",
					variant: "secondary",
					onClick: handleDownloadSvg,
					title: "Download SVG",
					"aria-label": "Download SVG",
					className: "h-auto gap-1 px-2 py-1 rounded-md text-[11px] font-medium bg-transparent border-transparent shadow-none text-neutral-600 hover:text-neutral-900 hover:bg-neutral-100",
					children: [/* @__PURE__ */ jsx("svg", {
						className: "size-3.5",
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: "1.5",
						strokeLinecap: "round",
						strokeLinejoin: "round",
						"aria-hidden": "true",
						children: /* @__PURE__ */ jsx("path", { d: "M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" })
					}), /* @__PURE__ */ jsx("span", { children: "SVG" })]
				})] }) : null, copyable ? /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx("span", {
					role: "status",
					"aria-live": "polite",
					className: "sr-only",
					children: copyStatus
				}), /* @__PURE__ */ jsx(Button, {
					type: "button",
					size: "xs",
					variant: "secondary",
					onClick: handleCopy,
					"aria-label": "Copy Value",
					title: copied ? "Copied!" : "Copy Value",
					className: "h-auto gap-1 px-2 py-1 rounded-md text-[11px] font-medium bg-transparent border-transparent shadow-none text-neutral-600 hover:text-neutral-900 hover:bg-neutral-100",
					children: copied ? /* @__PURE__ */ jsxs("span", {
						className: "inline-flex items-center gap-1 text-emerald-600 font-semibold",
						children: [/* @__PURE__ */ jsx("svg", {
							className: "size-3.5",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: "1.5",
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx("path", { d: "M4 12l5 5L20 7" })
						}), /* @__PURE__ */ jsx("span", { children: "Copied!" })]
					}) : /* @__PURE__ */ jsxs("span", {
						className: "inline-flex items-center gap-1",
						children: [/* @__PURE__ */ jsxs("svg", {
							className: "size-3.5",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: "1.5",
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: [/* @__PURE__ */ jsx("path", { d: "M16 12.9V17.1C16 20.6 14.6 22 11.1 22H6.9C3.4 22 2 20.6 2 17.1V12.9C2 9.4 3.4 8 6.9 8H11.1C14.6 8 16 9.4 16 12.9Z" }), /* @__PURE__ */ jsx("path", { d: "M22 6.9V11.1C22 14.6 20.6 16 17.1 16H16V12.9C16 9.4 14.6 8 11.1 8H8V6.9C8 3.4 9.4 2 12.9 2H17.1C20.6 2 22 3.4 22 6.9Z" })]
						}), /* @__PURE__ */ jsx("span", { children: "Copy Value" })]
					})
				})] }) : null]
			}) : null
		]
	});
});
QrCode.displayName = "QrCode";
//#endregion
export { QrCode };
