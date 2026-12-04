Extra settings per component, merged over manifest/overrides.mjs,
manifest/hyperiux-overrides.mjs, manifest/bloomin.mjs and manifest/woo.mjs
by tools/generate.mjs (files read in name order):

- `props`: merged key by key (a key here replaces the same key there);
- `parts`: appended;
- a prop spec may set `group`: content, appearance, animation, interaction or settings;
- anything else (layout, slots, children…): replaced.

Each file exports `default { ComponentName: { props, parts, … } }`.
