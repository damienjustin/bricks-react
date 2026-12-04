/**
 * 3D text (drei <Text>, troika) downloads Roboto from a CDN when no font is
 * given. Effects that use it get Roboto Flex, shipped with the plugin
 * (a static, Latin-only WOFF: troika does not read WOFF2 nor variable fonts).
 */
import { configureTextBuilder } from 'troika-three-text';
import font from '../fonts/roboto-flex-troika.woff?url';

configureTextBuilder({ defaultFontURL: new URL(font, import.meta.url).href });
