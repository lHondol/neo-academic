import * as React from "react"
import {cva, type VariantProps} from "class-variance-authority"
import {cn} from "@/lib/utils"

const alertVariants = cva(
    "relative w-full rounded-lg border px-4 py-3 text-sm grid has-[>svg]:grid-cols-[calc(var(--spacing)*4)_1fr] grid-cols-[0_1fr] has-[>svg]:gap-x-3 gap-y-0.5 items-start [&>svg]:size-4 [&>svg]:translate-y-0.5 [&>svg]:text-current",
    {
        variants: {
            variant: {
                default: "bg-background text-foreground",
                destructive:
                    "bg-background text-destructive border-border [&>svg]:text-destructive *:data-[slot=alert-description]:text-destructive/80",
            },
        },
        defaultVariants: {
            variant: "default",
        },
    }
)

function Alert({
                   className,
                   variant,
                   autoClose = true,
                   duration = 3000,
                   onClose,
                   ...props
               }: React.ComponentProps<"div"> &
    VariantProps<typeof alertVariants> & {
    autoClose?: boolean
    duration?: number
    onClose?: () => void
}) {
    const [visible, setVisible] = React.useState(false)

    // Animate IN when mounted
    React.useEffect(() => {
        const enterTimer = setTimeout(() => setVisible(true), 10)
        return () => clearTimeout(enterTimer)
    }, [])

    // Animate OUT if autoClose
    React.useEffect(() => {
        if (!autoClose) return

        const closeTimer = setTimeout(() => {
            setVisible(false)
            const removeTimer = setTimeout(() => {
                onClose?.()
            }, 300) // match CSS duration

            return () => clearTimeout(removeTimer)
        }, duration)

        return () => clearTimeout(closeTimer)
    }, [autoClose, duration, onClose])

    return (
        <div
            data-slot="alert"
            role="alert"
            className={cn(
                alertVariants({variant}),
                "fixed top-4 right-4 z-50 w-[400px] min-h-[100px] shadow-lg transition-all duration-300",
                visible
                    ? "opacity-100 translate-y-0"
                    : "opacity-0 -translate-y-2",
                className
            )}
            {...props}
        />
    )
}

function AlertTitle({className, ...props}: React.ComponentProps<"div">) {
    return (
        <div
            data-slot="alert-title"
            className={cn(
                "col-start-2 line-clamp-1 min-h-4 font-medium tracking-tight",
                className
            )}
            {...props}
        />
    )
}

function AlertDescription({
                              className,
                              ...props
                          }: React.ComponentProps<"div">) {
    return (
        <div
            data-slot="alert-description"
            className={cn(
                "text-muted-foreground col-start-2 grid justify-items-start gap-1 text-sm [&_p]:leading-relaxed",
                className
            )}
            {...props}
        />
    )
}

export {Alert, AlertTitle, AlertDescription}
