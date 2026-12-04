import Stepper, { Step } from '@rb/Components/Stepper/Stepper';
import type { ComponentProps, ReactNode } from 'react';

interface StepData {
  title?: string;
  description?: string;
  content?: ReactNode;
  icon?: ReactNode;
}

const DEMO: StepData[] = [
  { title: 'Welcome', description: 'Get started', content: 'Welcome to the React Bits stepper!' },
  { title: 'Details', description: 'Tell us more', content: 'Each step can hold any content.' },
  { title: 'Finish', description: 'All done', content: 'You made it to the last step.' }
];

/** Steps come from a Bricks repeater (title, description, icon, rich content). */
export default function StepperAdapter({ steps, ...rest }: ComponentProps<typeof Stepper> & { steps?: StepData[] }) {
  const list = steps && steps.length ? steps : DEMO;
  return (
    <Stepper {...rest}>
      {list.map((step, i) => (
        <Step key={i} title={step.title} description={step.description} icon={step.icon}>
          {step.content}
        </Step>
      ))}
    </Stepper>
  );
}
