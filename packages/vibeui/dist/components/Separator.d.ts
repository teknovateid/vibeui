import * as React from 'react';
export interface SeparatorProps extends React.HTMLAttributes<HTMLDivElement> {
    orientation?: 'horizontal' | 'vertical';
    text?: React.ReactNode;
    decorative?: boolean;
    ref?: React.Ref<HTMLDivElement>;
}
export declare function Separator({ orientation, text, decorative, ref, className, children, ...props }: SeparatorProps): React.JSX.Element;
