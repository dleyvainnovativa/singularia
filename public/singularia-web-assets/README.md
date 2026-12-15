# Singularia website image kit

## Logo and icons

| File | Where to use it |
| --- | --- |
| `brand/singularia-full-logo.png` | Footer, about page or brand presentation. Includes “Donde el Arte toma forma.” |
| `brand/singularia-logo.png` | Stacked logo with emblem and wordmark. |
| `brand/singularia-wordmark.png` | Slim desktop and mobile navbars. |
| `brand/singularia-emblem.png` | Emblem on its own, with a snug rectangular frame. |
| `brand/singularia-icon.png` | Square, transparent 512 × 512 PNG for compact branding. |
| `icons/favicon.ico` | Browser icon with 16, 32 and 48 px frames. |
| `icons/favicon-16.png`, `icons/favicon-32.png` | PNG browser icon sizes. |
| `icons/apple-touch-icon.png` | 180 × 180 icon for iOS home-screen bookmarks. |
| `icons/icon-192.png`, `icons/icon-512.png` | App icon sizes for a web manifest. |
| `social/singularia-og.jpg` | 1200 × 630 link preview for social media and messaging. |

The brand PNGs have transparent backgrounds. Browser and home-screen icons use an ivory background to keep the emblem visible on light and dark browser themes.

## Website photography

| Image | Desktop WebP | Mobile WebP |
| --- | --- | --- |
| Homepage hero | `photos/hero-desktop.webp` · 1536 × 1024 | `photos/hero-mobile.webp` · 800 × 1000 |
| Collection | `photos/collection-desktop.webp` · 1440 × 960 | `photos/collection-mobile.webp` · 800 × 1000 |
| Studio | `photos/studio-desktop.webp` · 1440 × 960 | `photos/studio-mobile.webp` · 800 × 1000 |

The desktop hero leaves space on the left for site copy. The mobile hero is cropped around the ceramics and works with copy above or below. The photographs are generated editorial imagery. Use photos of the actual pieces on individual product pages.

## Example markup

The example assumes the folders are served from `/assets/singularia/`.

```html
<link rel="icon" href="/assets/singularia/icons/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32"
      href="/assets/singularia/icons/favicon-32.png">
<link rel="apple-touch-icon" href="/assets/singularia/icons/apple-touch-icon.png">
<meta property="og:image" content="https://example.com/assets/singularia/social/singularia-og.jpg">

<picture>
  <source media="(max-width: 767px)"
          srcset="/assets/singularia/photos/hero-mobile.webp"
          width="800" height="1000">
  <img src="/assets/singularia/photos/hero-desktop.webp"
       width="1536" height="1024" fetchpriority="high"
       alt="Jarrones de cerámica verde y una esfera dorada sobre piedra clara">
</picture>
```

Set the image width in CSS and keep `height: auto` to preserve the crop.
