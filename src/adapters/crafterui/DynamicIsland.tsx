/**
 * CrafterUI Dynamic Island, optionally with the row of state buttons of its
 * demo (vendor/crafterui/.../examples/dynamic-island-demo.tsx) so visitors can
 * switch it between idle, ring, silent and timer. Without the buttons it is
 * the bare island, as before.
 */
import { useState } from 'react';
import { DynamicIsland as Base, ISLAND_STATES, type DynamicIslandProps, type IslandState } from '@cui/ui/dynamic-island';
import { cn } from '@/lib/utils';

interface Props extends Omit<DynamicIslandProps, 'state' | 'onStateChange' | 'className'> {
  /** Show the state buttons under the island. */
  showControls?: boolean;
  /** Button label of the idle state. */
  idleLabel?: string;
  /** Buttons that the row shows, in order. */
  controlStates?: IslandState[];
}

export default function DynamicIsland({ showControls = false, idleLabel = 'Idle', controlStates, ...props }: Props) {
  const [state, setState] = useState<IslandState>(props.defaultState ?? 'silent');
  if (!showControls) return <Base {...props} />;

  const labels: Record<IslandState, string> = {
    idle: idleLabel,
    ring: props.ringLabel ?? 'Ring',
    silent: props.silentLabel ?? 'Silent',
    timer: props.timerLabel ?? 'Timer'
  };
  const accents: Partial<Record<IslandState, string>> = {
    ring: props.ringColor ?? '#30D158',
    silent: props.silentColor ?? '#FD4F30',
    timer: props.timerColor ?? '#E9A23C'
  };
  const list = controlStates?.length ? controlStates.filter(s => ISLAND_STATES.includes(s)) : ISLAND_STATES;

  return (
    <div className="flex flex-col items-center gap-8">
      <Base {...props} state={state} onStateChange={setState} />
      <div className="flex flex-wrap items-center justify-center gap-7">
        {list.map(key => {
          const active = key === state;
          const accent = accents[key];
          const tint = active && accent ? { color: accent } : undefined;
          return (
            <button
              key={key}
              type="button"
              onClick={() => setState(key)}
              aria-pressed={active}
              className={cn(
                'cursor-pointer text-sm font-medium transition-colors',
                'focus-visible:underline focus-visible:underline-offset-4 focus-visible:outline-none',
                active ? (accent ? '' : 'text-foreground') : 'text-muted-foreground hover:text-foreground'
              )}
              style={tint}
            >
              {labels[key]}
            </button>
          );
        })}
      </div>
    </div>
  );
}
