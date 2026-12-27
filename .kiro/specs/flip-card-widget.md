# Spec: Flip Card Widget

## Overview

**Feature**: Flip Card Widget for Turbo Addons Elementor  
**Version**: 1.9.2  
**Type**: Free (basic) / Pro (advanced styles)  
**Status**: Ready to Implement

---

## Requirements

### কী বানাতে হবে?

একটা Flip Card widget যেখানে card-এর সামনে (front) একটা content থাকবে, আর hover করলে পিছনে (back) আরেকটা content দেখাবে। CSS 3D flip animation দিয়ে।

### User Stories

- [ ] User front side-এ title, icon/image, description দিতে পারবে
- [ ] User back side-এ আলাদা title, description, button দিতে পারবে
- [ ] User flip direction (horizontal/vertical) choose করতে পারবে
- [ ] User front ও back-এর background color/image আলাদা করতে পারবে
- [ ] Widget responsive হবে
- [ ] Pro: 3টা extra flip style থাকবে (fade, slide, zoom)

---

## Design

### Widget Controls

#### Content Tab — Front Side
| Control | Type | Default |
|---|---|---|
| `front_icon` | ICONS | `fas fa-star` |
| `front_title` | TEXT | `'Front Title'` |
| `front_description` | TEXTAREA | `'Front description here'` |

#### Content Tab — Back Side
| Control | Type | Default |
|---|---|---|
| `back_title` | TEXT | `'Back Title'` |
| `back_description` | TEXTAREA | `'Back description here'` |
| `back_button_text` | TEXT | `'Learn More'` |
| `back_button_link` | URL | `''` |

#### Content Tab — Settings
| Control | Type | Default | Options |
|---|---|---|---|
| `flip_direction` | SELECT | `horizontal` | horizontal, vertical |
| `flip_height` | SLIDER | `250` | 100–600px |

#### Style Tab — Front
| Control | Type | Default |
|---|---|---|
| `front_bg_color` | COLOR | `#4054b2` |
| `front_title_color` | COLOR | `#ffffff` |
| `front_desc_color` | COLOR | `#ffffffcc` |
| `front_icon_color` | COLOR | `#ffffff` |
| `front_icon_size` | SLIDER | `40px` |

#### Style Tab — Back
| Control | Type | Default |
|---|---|---|
| `back_bg_color` | COLOR | `#23a455` |
| `back_title_color` | COLOR | `#ffffff` |
| `back_desc_color` | COLOR | `#ffffffcc` |
| `back_btn_bg_color` | COLOR | `#ffffff` |
| `back_btn_text_color` | COLOR | `#23a455` |

#### Style Tab — Card
| Control | Type | Default |
|---|---|---|
| `border_radius` | DIMENSIONS | `10px` |
| `padding` | DIMENSIONS | `30px` |

---

## HTML Output Structure

```html
<div class="trad-flip-card" data-direction="horizontal">
    <div class="trad-flip-card-inner">

        <!-- Front Side -->
        <div class="trad-flip-card-front">
            <div class="trad-flip-card-icon"><!-- icon --></div>
            <h3 class="trad-flip-card-front-title"><!-- front_title --></h3>
            <p class="trad-flip-card-front-desc"><!-- front_description --></p>
        </div>

        <!-- Back Side -->
        <div class="trad-flip-card-back">
            <h3 class="trad-flip-card-back-title"><!-- back_title --></h3>
            <p class="trad-flip-card-back-desc"><!-- back_description --></p>
            <a href="<!-- link -->" class="trad-flip-card-btn"><!-- back_button_text --></a>
        </div>

    </div>
</div>
```

---

## Implementation Plan

### Step 1 — Widget PHP File
- [ ] `widgets/flip-card.php` তৈরি করো
- [ ] Class: `TRAD_Widget_Flip_Card`
- [ ] `get_name()` → `'trad-flip-card'`
- [ ] `get_title()` → `'Flip Card'`
- [ ] `get_icon()` → `'eicon-flip-box'`
- [ ] `get_categories()` → `['turbo-addons']`
- [ ] `get_keywords()` → `['flip', 'card', 'hover', 'turbo']`
- [ ] `register_controls()` — সব controls add করো
- [ ] `render()` — HTML output লেখো
- [ ] `enqueue_scripts()` — CSS/JS enqueue করো

### Step 2 — CSS File
- [ ] `assets/css/custom-css/flip-card.css` তৈরি করো
- [ ] CSS 3D flip animation লেখো (transform-style: preserve-3d)
- [ ] Horizontal ও vertical direction handle করো
- [ ] Responsive styles add করো

### Step 3 — Widget Registration
- [ ] `helper/helper.php` → `trad_get_widget_lists()` এ add করো:
  ```php
  'flip-card' => 'flip-card.php',
  ```
- [ ] `turbo-addons-elementor.php` → default `$widgets` array-তে add করো:
  ```php
  'flip-card',
  ```

### Step 4 — Pro Features
- [ ] Extra flip styles (fade, slide, zoom) wrap করো:
  ```php
  if ( defined( 'TURBO_ADDONS_PRO_VERSION' ) ) {
      // pro flip style controls
  }
  ```
- [ ] `admin/all-pro-widgets-list-promotion.php` এ promotion entry add করো

### Step 5 — Testing
- [ ] Editor-এ widget দেখা যাচ্ছে `turbo-addons` category-তে
- [ ] Front/back content সঠিকভাবে দেখাচ্ছে
- [ ] Hover করলে flip animation কাজ করছে
- [ ] Horizontal ও vertical direction দুটোই কাজ করছে
- [ ] Mobile-এ touch করলে flip হচ্ছে
- [ ] Style controls কাজ করছে
- [ ] Pro features free version-এ দেখাচ্ছে না

---

## File Checklist

```
widgets/
└── flip-card.php                        ✅ তৈরি করতে হবে

assets/css/custom-css/
└── flip-card.css                        ✅ তৈরি করতে হবে

helper/
└── helper.php                           ✅ update করতে হবে

turbo-addons-elementor.php               ✅ update করতে হবে
```

---

## Acceptance Criteria

1. Widget Elementor panel-এ "Turbo Addons" category-তে দেখা যাবে
2. Front ও back side-এ আলাদা content দেওয়া যাবে
3. Hover করলে smooth 3D flip animation হবে
4. সব style controls কাজ করবে
5. Mobile-এ responsive হবে
6. Console-এ কোনো JS error থাকবে না
7. Pro features free version-এ locked থাকবে

