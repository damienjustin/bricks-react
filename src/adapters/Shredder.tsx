import Shredder from '@rb/Micro/Shredder/Shredder';

interface Row {
  id: number;
  title?: string;
  text?: string;
  image?: string;
}

const DEMO: Omit<Row, 'id'>[] = [
  { title: 'Old invoice.pdf', text: 'Drag me into the shredder', image: 'https://picsum.photos/seed/rbb31/96/96' },
  { title: 'Draft v1.docx', text: 'Nobody needs this anymore', image: 'https://picsum.photos/seed/rbb32/96/96' },
  { title: 'Screenshot.png', text: 'Swipe it away', image: 'https://picsum.photos/seed/rbb33/96/96' },
  { title: 'Notes.txt', text: 'Gone for good', image: 'https://picsum.photos/seed/rbb34/96/96' }
];

interface Props {
  items?: Omit<Row, 'id'>[];
  surfaceColor?: string;
  textColor?: string;
  [key: string]: unknown;
}

/** Rows come from a Bricks repeater and render as simple file cards. */
export default function ShredderAdapter({ items, surfaceColor = '#1f1f23', textColor = '#fafafa', ...rest }: Props) {
  const rows: Row[] = (items && items.length ? items : DEMO).map((row, i) => ({ ...row, id: i + 1 }));
  return (
    <Shredder
      {...rest}
      items={rows}
      renderItem={(item: Row) => (
        <div className="rbb-shred-row" style={{ background: surfaceColor, color: textColor }}>
          {item.image ? <img src={item.image} alt="" draggable={false} /> : null}
          <div>
            {item.title ? <strong>{item.title}</strong> : null}
            {item.text ? <span>{item.text}</span> : null}
          </div>
        </div>
      )}
    />
  );
}
