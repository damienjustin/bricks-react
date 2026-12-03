import ScrollStack, { ScrollStackItem } from '@rb/Components/ScrollStack/ScrollStack';
import { Children, type ComponentProps } from 'react';

/** Each Bricks child element becomes one stacked card. */
export default function ScrollStackAdapter({ children, ...rest }: ComponentProps<typeof ScrollStack>) {
  return (
    <ScrollStack {...rest}>
      {Children.map(children, (child, i) => (
        <ScrollStackItem key={i}>{child}</ScrollStackItem>
      ))}
    </ScrollStack>
  );
}
