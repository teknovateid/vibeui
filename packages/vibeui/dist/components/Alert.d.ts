import * as React from 'react';
import { type VibeSoundSetting } from '../lib/sound';
import { type CardAlertAppearance, type CardAlertSize } from './Card';
import { type AlertAlign, type AlertAnimation, type AlertBlur, type AlertPosition, type AlertType } from '../lib/alert-context';
export { useOptionalVibeAlert, useVibeAlert, type AlertActionConfig, type AlertAlign, type AlertAnimation, type AlertBlur, type AlertContextValue, type AlertOptions, type AlertPosition, type AlertType, } from '../lib/alert-context';
/** Clears persisted open/dismissed React alert state matching Blade `vibeAlert.reset(id?)`. */
export declare function resetVibeAlert(id?: string): void;
export interface AlertProviderProps {
    position?: AlertPosition;
    align?: AlertAlign;
    timeout?: number | false;
    sound?: VibeSoundSetting;
    blur?: AlertBlur;
    ambient?: boolean;
    closeOnOutside?: boolean;
    persist?: boolean;
    animation?: AlertAnimation;
    children: React.ReactNode;
}
export declare function AlertProvider({ position, align, timeout, sound, blur, ambient, closeOnOutside, persist, animation, children, }: AlertProviderProps): React.JSX.Element;
export interface AlertBannerProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    variant?: Exclude<AlertType, 'confirm' | 'danger' | 'destructive'> | 'danger' | 'destructive';
    appearance?: CardAlertAppearance;
    size?: CardAlertSize;
    title?: string;
}
export declare const AlertBanner: React.ForwardRefExoticComponent<AlertBannerProps & React.RefAttributes<HTMLDivElement>>;
