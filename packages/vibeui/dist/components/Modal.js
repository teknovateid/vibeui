'use client';
import { cn } from "../lib/cn.js";
import { useDialogController } from "../hooks/useDialogController.js";
import { Button } from "./Button.js";
import { VibeMotion } from "../lib/motion-engine.js";
import { canAnimateElement, hasWaapiSupport, playManagedMotion, presetManagedMotion } from "../lib/motion.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Modal.tsx
var OPEN_MODAL_EVENT = "vibe:modal:open";
var CLOSE_MODAL_EVENT = "vibe:modal:close";
var TOGGLE_MODAL_EVENT = "vibe:modal:toggle";
function extractModalEventTarget(detail) {
	if (typeof detail === "string") return detail;
	if (Array.isArray(detail)) return typeof detail[0] === "string" ? detail[0] : void 0;
	if (detail && typeof detail === "object") {
		const obj = detail;
		if (typeof obj.id === "string") return obj.id;
		const first = Object.values(obj)[0];
		return typeof first === "string" ? first : void 0;
	}
}
function normalizeModalAnimation(animation) {
	if (!animation || animation === "false" || animation === "none") return false;
	if (animation === true || animation === "auto") return "fade-up";
	return animation;
}
function openModal(id) {
	if (typeof window === "undefined") return;
	window.dispatchEvent(new CustomEvent(OPEN_MODAL_EVENT, { detail: id }));
}
function closeModal(id = "*") {
	if (typeof window === "undefined") return;
	window.dispatchEvent(new CustomEvent(CLOSE_MODAL_EVENT, { detail: id }));
}
function toggleModal(id) {
	if (typeof window === "undefined") return;
	window.dispatchEvent(new CustomEvent(TOGGLE_MODAL_EVENT, { detail: id }));
}
function closeAllModals() {
	closeModal("*");
}
var ModalContext = React$1.createContext(null);
var MODAL_SIZES = {
	xs: "sm:max-w-xs",
	sm: "sm:max-w-sm",
	md: "sm:max-w-md",
	lg: "sm:max-w-lg",
	xl: "sm:max-w-xl",
	"2xl": "sm:max-w-2xl",
	"3xl": "sm:max-w-3xl",
	"4xl": "sm:max-w-4xl",
	"5xl": "sm:max-w-5xl",
	"6xl": "sm:max-w-6xl",
	"7xl": "sm:max-w-7xl",
	full: "sm:max-w-full"
};
var MODAL_POSITIONS = {
	top: "mt-16 sm:mt-24 mb-auto mx-auto",
	center: "m-auto",
	bottom: "mt-auto mb-16 sm:mb-24 mx-auto"
};
var MODAL_VARIANTS = {
	default: "bg-card border border-border",
	elevated: "bg-card border border-border shadow-md",
	container: "bg-container text-container-foreground border border-container-border shadow-xs"
};
function hasModalLayoutSlots(children, depth = 0) {
	if (depth > 2) return false;
	return React$1.Children.toArray(children).some((child) => {
		if (!React$1.isValidElement(child)) return false;
		if (child.type === ModalHeader || child.type === ModalContent || child.type === ModalFooter) return true;
		if ((child.type === React$1.Fragment || child.type === "form") && child.props?.children) return hasModalLayoutSlots(child.props.children, depth + 1);
		return false;
	});
}
var Modal = React$1.forwardRef(function Modal({ id, open: controlledOpen, defaultOpen, show, onOpenChange, dismissible = true, showClose, dismissibleButton, persist = false, size, maxWidth = "2xl", position = "center", variant = "default", animation = "fade-up", backdropClassName, title, description, footer, className, children, ...props }, forwardedRef) {
	const reactId = React$1.useId();
	const modalId = id ?? `vibe-modal-${reactId}`;
	const titleId = `${modalId}-title`;
	const descId = `${modalId}-description`;
	const effectiveSize = size ?? maxWidth;
	const resolvedSizeClass = MODAL_SIZES[effectiveSize] ?? (effectiveSize || MODAL_SIZES["2xl"]);
	const resolvedShowClose = showClose ?? dismissibleButton ?? true;
	const normalizedAnimation = normalizeModalAnimation(animation);
	const persistStorageKey = persist && id ? `vibe-modal:${id}` : null;
	const isControlled = controlledOpen !== void 0;
	const initialUncontrolled = defaultOpen ?? show ?? false;
	const [uncontrolledOpen, setUncontrolledOpen] = React$1.useState(() => {
		if (!isControlled && persistStorageKey && typeof window !== "undefined") try {
			const raw = window.localStorage.getItem(persistStorageKey);
			if (raw) {
				const parsed = JSON.parse(raw);
				if (typeof parsed.open === "boolean") return parsed.open;
			}
		} catch {}
		return initialUncontrolled;
	});
	const open = isControlled ? controlledOpen : uncontrolledOpen;
	const openRef = React$1.useRef(open);
	openRef.current = open;
	const setOpen = React$1.useCallback((next) => {
		if (!isControlled) setUncontrolledOpen(next);
		onOpenChange?.(next);
	}, [isControlled, onOpenChange]);
	const hydratedPersistRef = React$1.useRef(false);
	React$1.useEffect(() => {
		if (!persistStorageKey || typeof window === "undefined") return;
		if (!hydratedPersistRef.current) {
			hydratedPersistRef.current = true;
			if (isControlled) try {
				const raw = window.localStorage.getItem(persistStorageKey);
				if (raw) {
					const parsed = JSON.parse(raw);
					if (typeof parsed.open === "boolean" && parsed.open !== open) {
						onOpenChange?.(parsed.open);
						return;
					}
				}
			} catch {}
		}
		try {
			window.localStorage.setItem(persistStorageKey, JSON.stringify({ open }));
		} catch {}
	}, [
		isControlled,
		onOpenChange,
		open,
		persistStorageKey
	]);
	React$1.useEffect(() => {
		if (typeof window === "undefined") return;
		const onOpen = (e) => {
			if (extractModalEventTarget(e.detail) === modalId) setOpen(true);
		};
		const onClose = (e) => {
			const target = extractModalEventTarget(e.detail);
			if (!target || target === modalId || target === "*") setOpen(false);
		};
		const onToggle = (e) => {
			if (extractModalEventTarget(e.detail) === modalId) setOpen(!openRef.current);
		};
		window.addEventListener(OPEN_MODAL_EVENT, onOpen);
		window.addEventListener(CLOSE_MODAL_EVENT, onClose);
		window.addEventListener(TOGGLE_MODAL_EVENT, onToggle);
		window.addEventListener("open-modal", onOpen);
		window.addEventListener("close-modal", onClose);
		window.addEventListener("toggle-modal", onToggle);
		return () => {
			window.removeEventListener(OPEN_MODAL_EVENT, onOpen);
			window.removeEventListener(CLOSE_MODAL_EVENT, onClose);
			window.removeEventListener(TOGGLE_MODAL_EVENT, onToggle);
			window.removeEventListener("open-modal", onOpen);
			window.removeEventListener("close-modal", onClose);
			window.removeEventListener("toggle-modal", onToggle);
		};
	}, [modalId, setOpen]);
	const shouldWaapiEntry = Boolean(normalizedAnimation && normalizedAnimation !== "pulse" && canAnimateElement(normalizedAnimation) && hasWaapiSupport());
	const useCssEntryFallback = Boolean(normalizedAnimation && (!shouldWaapiEntry || normalizedAnimation === "pulse"));
	const isManagedMotion = shouldWaapiEntry || !normalizedAnimation;
	const { dialogRef, popping, entranceSettled, requestClose, dialogEventProps } = useDialogController({
		open,
		onOpenChange: setOpen,
		dismissible,
		autoFocusFirstField: true,
		shouldUseManagedMotion: isManagedMotion,
		onEnter: (dialog, markSettled) => {
			if (!shouldWaapiEntry) return;
			if (normalizedAnimation === "fade-up") playManagedMotion(dialog, {
				opacity: [.001, 1],
				scale: [.95, 1],
				y: [8, 0]
			}, {
				...VibeMotion.SPRING.popover,
				keepManagedClass: true,
				onSettled: markSettled
			});
			else if (normalizedAnimation && normalizedAnimation !== "pulse") presetManagedMotion(normalizedAnimation === "pop" ? "popIn" : normalizedAnimation, dialog, {
				keepManagedClass: true,
				onSettled: markSettled
			});
		},
		onExit: (dialog, finishClose) => {
			if (!canAnimateElement(normalizedAnimation) || !hasWaapiSupport()) return false;
			if (dialog.getBoundingClientRect().width === 0) return false;
			const rawOpacity = Number.parseFloat(window.getComputedStyle(dialog).opacity);
			const startOpacity = Number.isFinite(rawOpacity) && rawOpacity > 0 ? Math.min(1, rawOpacity) : 1;
			dialog.classList.add("is-closing", "vibe-motion-managed");
			let backdropAnim = null;
			if (typeof dialog.animate === "function") try {
				backdropAnim = dialog.animate([{ opacity: startOpacity }, { opacity: 0 }], {
					duration: 380,
					easing: "cubic-bezier(0.4, 0, 0.2, 1)",
					fill: "forwards",
					pseudoElement: "::backdrop"
				});
			} catch {
				backdropAnim = null;
			}
			const exitCtrl = playManagedMotion(dialog, {
				opacity: [startOpacity, 0],
				scale: [1, .96],
				y: [0, 8]
			}, {
				duration: .38,
				ease: [
					.4,
					0,
					.2,
					1
				],
				keepTransform: true,
				keepManagedClass: true
			});
			Promise.race([Promise.allSettled([exitCtrl?.finished, backdropAnim?.finished].filter(Boolean)), new Promise((resolve) => window.setTimeout(resolve, 550))]).finally(() => {
				finishClose();
				try {
					backdropAnim?.cancel?.();
				} catch {}
			});
			return true;
		},
		onPop: (dialog) => {
			if (!canAnimateElement(normalizedAnimation)) return;
			playManagedMotion(dialog, { scale: [
				1,
				1.028,
				.992,
				1
			] }, {
				duration: .28,
				ease: "outExpo",
				keepManagedClass: true
			});
		}
	});
	React$1.useEffect(() => {
		if (!open) return;
		const autoTarget = dialogRef.current?.querySelector("[autofocus]");
		if (autoTarget) autoTarget.focus();
	}, [dialogRef, open]);
	const dialogAttrs = { closedby: dismissible ? "any" : "none" };
	const hasCompoundSlots = hasModalLayoutSlots(children);
	const { "aria-labelledby": callerAriaLabelledBy, "aria-describedby": callerAriaDescribedBy, ...restProps } = props;
	const ariaLabelledBy = callerAriaLabelledBy ?? (props["aria-label"] ? void 0 : title ? titleId : void 0);
	const ariaDescribedBy = callerAriaDescribedBy ?? (description ? descId : void 0);
	const setDialogRef = React$1.useCallback((node) => {
		dialogRef.current = node;
		if (typeof forwardedRef === "function") forwardedRef(node);
		else if (forwardedRef) forwardedRef.current = node;
	}, [dialogRef, forwardedRef]);
	return /* @__PURE__ */ jsx(ModalContext.Provider, {
		value: { requestClose },
		children: /* @__PURE__ */ jsxs("dialog", {
			ref: setDialogRef,
			id: modalId,
			"aria-labelledby": ariaLabelledBy,
			"aria-describedby": ariaDescribedBy,
			...dialogAttrs,
			...dialogEventProps,
			className: cn("vibe-modal vibe-modal-container relative p-0 overflow-hidden text-left shadow-2xl w-[calc(100%-2rem)] max-h-[calc(100dvh-2rem)] overflow-y-auto text-card-foreground backdrop:bg-black/60 backdrop:backdrop-blur-xs", resolvedSizeClass, MODAL_POSITIONS[position] ?? MODAL_POSITIONS.center, MODAL_VARIANTS[variant] ?? MODAL_VARIANTS.default, dismissible && "vibe-modal-dismissible", isManagedMotion && "vibe-motion-managed", useCssEntryFallback && open && normalizedAnimation && (normalizedAnimation === "pulse" || !entranceSettled) && `animate-vibe-${normalizedAnimation}`, popping && "animate-vibe-dismiss-pop", backdropClassName, className),
			...restProps,
			children: [
				resolvedShowClose ? /* @__PURE__ */ jsx("div", {
					className: "absolute top-4 right-4 z-10",
					children: /* @__PURE__ */ jsx(Button, {
						type: "button",
						variant: "ghost",
						size: "icon-sm",
						onClick: requestClose,
						"aria-label": "Close modal",
						className: "vibe-modal-close text-muted-foreground hover:text-foreground cursor-pointer rounded-lg",
						children: /* @__PURE__ */ jsx("svg", {
							className: "size-4",
							fill: "none",
							viewBox: "0 0 24 24",
							stroke: "currentColor",
							strokeWidth: "1.5",
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx("path", { d: "M19 5L5 19M19 19L5 5" })
						})
					})
				}) : null,
				title || description ? /* @__PURE__ */ jsxs(ModalHeader, { children: [title ? /* @__PURE__ */ jsx(ModalTitle, {
					id: titleId,
					children: title
				}) : null, description ? /* @__PURE__ */ jsx(ModalDescription, {
					id: descId,
					children: description
				}) : null] }) : null,
				children ? hasCompoundSlots ? children : /* @__PURE__ */ jsx(ModalContent, { children }) : null,
				footer ? /* @__PURE__ */ jsx(ModalFooter, { children: footer }) : null
			]
		})
	});
});
Modal.displayName = "Modal";
var ModalClose = React$1.forwardRef(function ModalClose({ children, onClick, className, ...props }, ref) {
	const ctx = React$1.useContext(ModalContext);
	return /* @__PURE__ */ jsx(Button, {
		ref,
		type: "button",
		variant: "secondary",
		onClick: (e) => {
			onClick?.(e);
			if (!e.defaultPrevented) ctx?.requestClose();
		},
		className,
		...props,
		children: children ?? "Close"
	});
});
ModalClose.displayName = "ModalClose";
var ModalHeader = React$1.forwardRef(function ModalHeader({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-modal-header relative px-6 py-4 flex flex-col gap-1 text-lg font-semibold text-foreground shrink-0 border-b border-border/80", className),
		...props
	});
});
ModalHeader.displayName = "ModalHeader";
var ModalTitle = React$1.forwardRef(function ModalTitle({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("h3", {
		ref,
		className: cn("text-lg font-semibold leading-none tracking-tight text-foreground pr-8", className),
		...props
	});
});
ModalTitle.displayName = "ModalTitle";
var ModalDescription = React$1.forwardRef(function ModalDescription({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("p", {
		ref,
		className: cn("text-sm font-normal text-muted-foreground", className),
		...props
	});
});
ModalDescription.displayName = "ModalDescription";
var ModalContent = React$1.forwardRef(function ModalContent({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-modal-content p-6 overflow-y-auto max-h-[calc(85vh-130px)] min-h-0 text-sm text-card-foreground space-y-4", className),
		...props
	});
});
ModalContent.displayName = "ModalContent";
var ModalFooter = React$1.forwardRef(function ModalFooter({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-modal-footer px-6 py-4 flex items-center justify-end gap-3 border-t border-border/80 bg-muted/20 shrink-0", className),
		...props
	});
});
ModalFooter.displayName = "ModalFooter";
//#endregion
export { Modal, ModalClose, ModalContent, ModalDescription, ModalFooter, ModalHeader, ModalTitle, closeAllModals, closeModal, openModal, toggleModal };
