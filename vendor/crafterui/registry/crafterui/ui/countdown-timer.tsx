"use client"

import * as React from "react"
import NumberFlow, { NumberFlowGroup } from "@number-flow/react"
import { Pause, Play, RotateCcw } from "lucide-react"
import { AnimatePresence, MotionConfig, motion } from "motion/react"

import { cn } from "@/lib/utils"

export interface CountdownTimerProps {
  /** Starting time in seconds. @default 33 */
  duration?: number
  /** Begin counting down immediately on mount. @default true */
  autoStart?: boolean
  /** Restart automatically when the timer reaches zero. @default false */
  loop?: boolean
  /** Render the play/pause and reset controls. @default true */
  showControls?: boolean
  /** Small uppercase caption shown above the numerals with a connector line. @default undefined */
  label?: string
  /** Accent color used for the primary play/pause control. @default "#ff3828" */
  accentColor?: string
  /** Called once the timer reaches zero (not fired while looping). @default undefined */
  onComplete?: () => void
  /** Classes for the root element. @default undefined */
  className?: string
  /** Classes applied to the numerals — set the display font here. @default undefined */
  digitClassName?: string
  // Bricks: editable separator, control labels and icons.
  /** Between minutes and seconds. @default ":" */
  separator?: string
  /** Screen-reader label of the play control. @default "Start timer" */
  startLabel?: string
  /** Screen-reader label of the pause control. @default "Pause timer" */
  pauseLabel?: string
  /** Screen-reader label of the reset control. @default "Reset timer" */
  resetLabel?: string
  /** Replaces the play glyph. @default undefined */
  playIcon?: React.ReactNode
  /** Replaces the pause glyph. @default undefined */
  pauseIcon?: React.ReactNode
  /** Replaces the reset glyph. @default undefined */
  resetIcon?: React.ReactNode
}

export function CountdownTimer({
  duration = 33,
  autoStart = true,
  loop = false,
  showControls = true,
  label,
  accentColor = "#ff3828",
  onComplete,
  className,
  digitClassName,
  // Bricks: see the props above.
  separator = ":",
  startLabel = "Start timer",
  pauseLabel = "Pause timer",
  resetLabel = "Reset timer",
  playIcon,
  pauseIcon,
  resetIcon,
}: CountdownTimerProps) {
  const [timeLeft, setTimeLeft] = React.useState(duration)
  const [running, setRunning] = React.useState(autoStart)

  // Reset when the configured duration changes.
  React.useEffect(() => {
    setTimeLeft(duration)
  }, [duration])

  React.useEffect(() => {
    if (!running) return

    const id = setInterval(() => {
      setTimeLeft((t) => {
        if (t <= 1) {
          if (loop) return duration
          setRunning(false)
          return 0
        }
        return t - 1
      })
    }, 1000)

    return () => clearInterval(id)
  }, [running, loop, duration])

  React.useEffect(() => {
    if (timeLeft === 0 && !loop) onComplete?.()
  }, [timeLeft, loop, onComplete])

  const toggle = () => {
    // Restart from the top if toggled after completion.
    if (timeLeft === 0) setTimeLeft(duration)
    setRunning((r) => !r)
  }

  const reset = () => {
    setRunning(false)
    setTimeLeft(duration)
  }

  const minutes = Math.floor(timeLeft / 60)
  const seconds = timeLeft % 60

  return (
    // NumberFlow already honours the preference on the numerals; this covers the
    // one thing it does not own - the play/pause glyph swap, which scales.
    <MotionConfig reducedMotion="user">
    <div
      className={cn(
        "[container-type:size] relative flex h-full w-full flex-col items-center justify-center gap-8",
        className
      )}
    >
      {label ? (
        <div className="absolute top-[11%] left-1/2 grid -translate-x-1/2 justify-items-center text-center">
          <span className="relative max-w-[12ch] text-[0.7rem] leading-tight tracking-wide uppercase opacity-40 after:absolute after:top-full after:left-1/2 after:h-16 after:w-px after:bg-gradient-to-b after:from-transparent after:to-current after:content-['']">
            {label}
          </span>
        </div>
      ) : null}

      <NumberFlowGroup>
        <div
          className={cn(
            "flex items-baseline leading-none font-bold tracking-tight tabular-nums",
            "text-[clamp(2rem,min(26cqw,40cqh),16rem)]",
            digitClassName
          )}
        >
          <NumberFlow value={minutes} trend={-1} />
          <span className="px-[0.04em]">{separator /* Bricks: was ":" */}</span>
          <NumberFlow
            value={seconds}
            trend={-1}
            format={{ minimumIntegerDigits: 2 }}
          />
        </div>
      </NumberFlowGroup>

      {showControls ? (
        <div className="flex w-fit items-center gap-2">
          <button
            type="button"
            onClick={toggle}
            aria-label={running ? pauseLabel : startLabel /* Bricks: were literals */}
            className="focus-visible:outline-foreground flex h-10 w-10 items-center justify-center rounded-full text-white transition-transform outline-none focus-visible:outline-2 focus-visible:outline-offset-2 active:scale-90"
            style={{ backgroundColor: accentColor }}
          >
            <AnimatePresence mode="wait" initial={false}>
              <motion.span
                key={running ? "pause" : "play"}
                initial={{ opacity: 0, scale: 0.5 }}
                animate={{ opacity: 1, scale: 1 }}
                exit={{ opacity: 0, scale: 0.5 }}
                transition={{ duration: 0.15 }}
              >
                {/* Bricks: custom icons when set. */}
                {running ? (
                  pauseIcon ?? <Pause className="h-4 w-4 fill-current" />
                ) : (
                  playIcon ?? <Play className="h-4 w-4 fill-current" />
                )}
              </motion.span>
            </AnimatePresence>
          </button>

          <button
            type="button"
            onClick={reset}
            aria-label={resetLabel /* Bricks: was "Reset timer" */}
            className="focus-visible:outline-foreground flex h-10 w-10 items-center justify-center rounded-full bg-black/[0.06] shadow-sm transition-transform outline-none focus-visible:outline-2 focus-visible:outline-offset-2 active:scale-90 dark:bg-white/10"
            style={{ color: accentColor }}
          >
            {resetIcon ?? <RotateCcw className="h-4 w-4" /> /* Bricks: custom icon */}
          </button>
        </div>
      ) : null}
    </div>
    </MotionConfig>
  )
}
