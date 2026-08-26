---
name: Technical Operations Interface
colors:
  surface: '#f7f9fb'
  surface-dim: '#d8dadc'
  surface-bright: '#f7f9fb'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f2f4f6'
  surface-container: '#eceef0'
  surface-container-high: '#e6e8ea'
  surface-container-highest: '#e0e3e5'
  on-surface: '#191c1e'
  on-surface-variant: '#444651'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f3'
  outline: '#757682'
  outline-variant: '#c5c5d3'
  surface-tint: '#4059aa'
  primary: '#00236f'
  on-primary: '#ffffff'
  primary-container: '#1e3a8a'
  on-primary-container: '#90a8ff'
  inverse-primary: '#b6c4ff'
  secondary: '#555f6d'
  on-secondary: '#ffffff'
  secondary-container: '#d6e0f1'
  on-secondary-container: '#596372'
  tertiary: '#002f38'
  on-tertiary: '#ffffff'
  tertiary-container: '#004754'
  on-tertiary-container: '#1dbcda'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dce1ff'
  primary-fixed-dim: '#b6c4ff'
  on-primary-fixed: '#00164e'
  on-primary-fixed-variant: '#264191'
  secondary-fixed: '#d9e3f4'
  secondary-fixed-dim: '#bdc7d8'
  on-secondary-fixed: '#121c28'
  on-secondary-fixed-variant: '#3e4755'
  tertiary-fixed: '#acedff'
  tertiary-fixed-dim: '#4cd7f6'
  on-tertiary-fixed: '#001f26'
  on-tertiary-fixed-variant: '#004e5c'
  background: '#f7f9fb'
  on-background: '#191c1e'
  surface-variant: '#e0e3e5'
typography:
  headline-xl:
    fontFamily: Inter
    fontSize: 36px
    fontWeight: '700'
    lineHeight: 44px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
    letterSpacing: -0.01em
  headline-md:
    fontFamily: Inter
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  body-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '400'
    lineHeight: 16px
  code-sm:
    fontFamily: JetBrains Mono
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
  label-caps:
    fontFamily: Inter
    fontSize: 11px
    fontWeight: '700'
    lineHeight: 16px
    letterSpacing: 0.05em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base: 4px
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  2xl: 48px
  container_max: 1440px
  gutter: 20px
---

## Brand & Style
The design system is engineered for high-utility technical environments where precision and reliability are paramount. It adopts a **Modern Dashboard** aesthetic—a synthesis of high-density data management and approachable user interface design. 

The personality is "Professional Industrial": robust enough for a workshop floor, yet refined enough for client-facing management. The UI prioritizes cognitive efficiency through a systematic layout, clear hierarchies, and a utilitarian feel that suggests a high-performance tool rather than a marketing site. White space is used intentionally to separate complex data sets, ensuring that technicians can navigate logs and device statuses without visual fatigue.

## Colors
The palette is rooted in **Deep Blue (#1E3A8A)** to establish authority and trust. **Industrial Gray (#4B5563)** provides a technical, neutral foundation for secondary information and structural elements. **Accent Cyan (#06B6D4)** is reserved strictly for primary calls to action and active states, ensuring high discoverability against the darker primary tones.

Surface colors utilize a range of cool slates (Neutral) to differentiate between background layers and elevated cards. A semantic status palette is employed for workshop workflows: Yellow for diagnostics, Blue for active work, Green for completion, and Slate for archival/delivery.

## Typography
This design system utilizes **Inter** for all primary interface elements due to its exceptional legibility in data-heavy contexts. For technical logs, serial numbers, and device IDs, **JetBrains Mono** is introduced to provide a clear distinction between narrative text and technical data strings.

Headlines use tighter letter spacing and heavier weights to feel "anchored" and robust. Body text maintains standard tracking for maximum readability during long-form diagnostic entries. A specific "label-caps" style is used for table headers and section metadata to provide a clear visual break from dynamic content.

## Layout & Spacing
The layout follows a **Fixed-Fluid Hybrid Grid**. Sidebars and navigation rails are fixed width (280px and 64px respectively) to ensure tool persistence, while the main content area utilizes a 12-column fluid grid. 

A strict 4px baseline grid ensures vertical rhythm. Data tables should use condensed vertical padding (8px) to maximize information density, while dashboard overview cards use more generous padding (24px) to promote focus. On mobile devices, the 12-column grid collapses to a single column with 16px side margins, and secondary dashboard widgets reflow into a vertical stack or horizontal scrollable list.

## Elevation & Depth
Hierarchy is established through **Tonal Layering** supplemented by **Ambient Shadows**. The background layer is the darkest neutral (Slate 50), with the primary workspace "Canvas" sitting slightly higher.

- **Level 0 (Background):** Slate 50. Used for the application underlay.
- **Level 1 (Cards/Tables):** White surface with a 1px Slate 200 border. No shadow.
- **Level 2 (Hover/Active):** White surface with a 4px blur, 2% opacity black shadow.
- **Level 3 (Modals/Overlays):** White surface with a 12px blur, 8% opacity black shadow to create distinct separation for critical diagnostic inputs.

Avoid heavy drop shadows; depth should feel like physical sheets of metal or glass stacked in a workshop environment.

## Shapes
The shape language is defined by **Rounded (2xl)** corners for primary containers to soften the "industrial" feel and make the software feel modern. 

- **Primary Containers & Cards:** 1rem (16px) - equivalent to `rounded-2xl`.
- **Buttons & Inputs:** 0.5rem (8px) - providing a more precise, tool-like appearance than the larger containers.
- **Status Badges/Tags:** Fully rounded (pill) to distinguish them from interactive buttons.
- **Data Table Rows:** 0px roundedness internally, with the parent container holding the 16px radius.

## Components
- **Buttons:** Primary buttons use the Cyan (#06B6D4) background with white text. Secondary buttons use a Slate 100 background with Deep Blue text. All buttons feature a subtle 1px inner top highlight to give a "tactile" pressed-metal feel.
- **Data Tables:** High-contrast headers (Slate 800 text on Slate 100 background). Rows feature a subtle hover state (#F1F5F9) and clear 1px borders. Use "JetBrains Mono" for SKU and ID columns.
- **Status Indicators:** Use a "Dot + Label" format. A solid 8px circle of the semantic color (e.g., Green for "Ready") placed next to the text label.
- **Device Chips:** Small, 8px rounded badges containing a device icon (Phone, Tablet, Laptop) and the model name, used within tables to quickly identify hardware types.
- **Input Fields:** Use a 1px Slate 300 border that thickens and changes to Cyan (#06B6D4) on focus. Include clear "Helper Text" in Body-sm for technical requirements (e.g., "Enter 15-digit IMEI").
- **Activity Feed:** A vertical list with a 2px left-aligned "timeline" track in Slate 200, connecting icons that represent different workshop stages.