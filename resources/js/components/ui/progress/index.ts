import type { VariantProps } from "class-variance-authority"
import { cva } from "class-variance-authority"

export { default as Progress } from "./Progress.vue"

export const progressVariants = cva("", {
  variants: {
    variant: {
      default: "bg-primary",
      xp: "bg-gradient-to-r from-amber-500 to-orange-500",
      success: "bg-success",
      warning: "bg-warning",
      info: "bg-info",
      destructive: "bg-destructive",
    },
    size: {
      sm: "h-2",
      md: "h-3",
      lg: "h-4",
    },
  },
  defaultVariants: {
    variant: "default",
    size: "md",
  },
})

export type ProgressVariants = VariantProps<typeof progressVariants>
