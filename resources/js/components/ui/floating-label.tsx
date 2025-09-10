import {PropsWithChildren, ComponentProps, isValidElement, ReactElement, cloneElement} from "react"
import { Label } from "@/components/ui/label"
import { cn } from "@/lib/utils"

interface FloatingLabelProps extends ComponentProps<"div"> {
    label: string
    htmlFor: string
}

function FloatingLabel({
                           label,
                           htmlFor,
                           className,
                           children,
                           ...rest
                       }: PropsWithChildren<FloatingLabelProps>) {

    let enhancedChildren = children;

    if (isValidElement(children)) {
        const child = children as ReactElement<{ className?: string }>;
        enhancedChildren = cloneElement(child, {
            className: cn(child.props.className, "peer", "pt-3"),
        });
    }

    return (
        <div className={cn("relative w-full", className)} {...rest}>
            {enhancedChildren}
            <Label
                htmlFor={htmlFor}
                className={cn(
                    "absolute left-[0.058rem] px-4 text-muted-foreground transition-all duration-200 pointer-events-none",
                    "top-1/2 -translate-y-1/2 text-base leading-none font-normal",
                    "peer-focus:top-3 peer-focus:text-xs peer-focus:text-floating-label",
                    "peer-[&:not(:placeholder-shown)]:top-3 peer-[&:not(:placeholder-shown)]:text-xs peer-[&:not(:placeholder-shown)]:text-floating-label"
                )}
            >
                {label}
            </Label>
        </div>
    )
}

export { FloatingLabel }
