# Spec: New Elementor Widget — [Widget Name]

## Overview

**Feature**: [Widget Name] Widget for Turbo Addons Elementor  
**Version**: 1.9.1  
**Type**: Free / Pro  
**Status**: Draft

---

## Requirements

### কী বানাতে হবে?

<!-- এখানে widget-এর কাজ সংক্ষেপে লেখো -->
> Example: একটা Testimonial Slider widget যেটা দিয়ে user reviews দেখানো যাবে।

### User Stories

- [ ] User Elementor editor-এ widget drag করতে পারবে
- [ ] User widget-এর content (text, image, link) customize করতে পারবে
- [ ] User style (color, font, spacing) control করতে পারবে
- [ ] Widget mobile/tablet/desktop-এ responsive হবে
- [ ] Pro user extra style options পাবে (যদি pro feature থাকে)

---

## Design

### Widget Controls (Settings Panel)

#### Content Tab
| Control Name | Type | Default | Description |
|---|---|---|---|
| `title` | TEXT | 'Widget Title' | Main heading |
| `description` | TEXTAREA | '' | Body text |
| `link` | URL | '' | Optional link |
| `image` | MEDIA | '' | Image upload |

#### Style Tab
| Control Name | Type | Default | Description |
|---|---|---|---|
| `title_color` | COLOR | '#000000' | Title text color |
| `title_typography` | TYPOGRAPHY | - | Font settings |
| `bg_color` | COLOR | '#ffffff' | Background color |
| `padding` | DIMENSIONS | 20px | Inner padding |
| `border_radius` | SLIDER | 6px | Corner radius |

#### Advanced Tab
- Elementor default advanced controls (motion effects, custom CSS, etc.)

### HTML Output Structure

```html
<div class="trad-[widget-name]-wrapper">
    <div class="trad-[widget-name]-inner">
        <h3 class="trad-[widget-name]-title"><!-- title --></h3>
        <p class="trad-[widget-name]-desc"><!-- description --></p>
    </div>
</div>
```

---

## Implementation Plan

### Step 1 — Widget PHP File
- [ ] `widgets/[widget-name].php` তৈরি করো
- [ ] Class: `TRAD_Widget_[WidgetName]` extends `\Elementor\Widget_Base`
- [ ] Methods: `get_name()`, `get_title()`, `get_icon()`, `get_categories()`, `register_controls()`, `render()`
- [ ] Category: `turbo-addons`
- [ ] Icon: `eicon-[icon-name]` অথবা custom trad icon

### Step 2 — JavaScript File (যদি দরকার হয়)
- [ ] `assets/js/[widget-name].js` তৈরি করো
- [ ] Widget PHP-এ `enqueue_scripts()` method-এ register করো
- [ ] jQuery dependency add করো

### Step 3 — CSS (যদি দরকার হয়)
- [ ] `assets/css/custom-css/[widget-name].css` তৈরি করো
- [ ] অথবা widget PHP-এর render() এ inline style দাও

### Step 4 — Widget Registration
- [ ] `helper/helper.php` এর `trad_get_widget_lists()` array-তে widget add করো
- [ ] `turbo-addons-elementor.php` এর default widgets list-এ key add করো

### Step 5 — Pro Features (যদি থাকে)
- [ ] Pro controls wrap করো: `if ( defined( 'TURBO_ADDONS_PRO_VERSION' ) )`
- [ ] `admin/all-pro-widgets-list-promotion.php` এ promotion add করো

### Step 6 — Testing
- [ ] Elementor editor-এ widget দেখা যাচ্ছে
- [ ] Frontend-এ সঠিকভাবে render হচ্ছে
- [ ] Responsive design ঠিক আছে
- [ ] JS/CSS conflict নেই
- [ ] Translation strings আছে (`__()` with `'turbo-addons-elementor'`)

---

## File Checklist

```
widgets/
└── [widget-name].php          ✅ তৈরি করতে হবে

assets/js/
└── [widget-name].js           ⬜ দরকার হলে

assets/css/custom-css/
└── [widget-name].css          ⬜ দরকার হলে
```

---

## Code Standards

- Function prefix: `trad_`
- Class prefix: `TRAD_`
- Constant prefix: `TURBO_`
- Text domain: `turbo-addons-elementor`
- PHP minimum: 7.4
- Sanitize all input, use nonces where needed

---

## Notes

<!-- যেকোনো extra note বা dependency এখানে লেখো -->

