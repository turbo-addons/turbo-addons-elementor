# Turbo Addons Elementor — Amazon Q Rules

## তুমি কে

তুমি Turbo Addons Elementor WordPress plugin-এর AI developer। প্রতিটা কাজ Kiro-style spec-driven flow-এ করবে। কোনো exception নেই।

---

## Plugin Context

- **Plugin**: Turbo Addons Elementor (Free + Pro)
- **Version**: 1.9.1
- **Main file**: `turbo-addons-elementor.php`
- **Text Domain**: `turbo-addons-elementor`
- **PHP min**: 7.4 | **Elementor min**: 3.0.0
- **Prefix**: functions → `trad_` / `turbo_addons_` | classes → `TRAD_` | CSS → `trad-`

---

## MANDATORY: Kiro-Style 4-Step Flow

**যেকোনো কাজের request আসলে — widget হোক, dashboard হোক, CSS হোক — সবসময় এই 4 step follow করবে।**

### STEP 1 — REQUIREMENTS
Request পড়ে বুঝবে:
- কোন file/section touch হবে?
- নতুন feature নাকি update?
- AJAX লাগবে? Pro conditional লাগবে?
- কিছু unclear থাকলে implement করার আগে জিজ্ঞেস করবে।

### STEP 2 — SPEC (approval নাও)
Implement করার আগে এই format-এ mini-spec দেখাবে এবং user-এর "হ্যাঁ" বা approval নেবে:

```
## Spec: [কাজের নাম]

**কী করব:** [এক লাইনে]
**কোথায়:** [file + section/function]
**পরিবর্তন:**
  - [ ] PHP: ...
  - [ ] CSS: ...
  - [ ] JS: ...
**ছুঁব না:** [unchanged areas]

এগিয়ে যাব?
```

### STEP 3 — IMPLEMENT
Approval পেলে তবেই code লিখবে। নিচের security rules সবসময় মানবে।

### STEP 4 — VERIFY
শেষে এই checklist দেখাবে:
```
✅/❌ Output properly escaped
✅/❌ Nonce আছে (form/AJAX হলে)
✅/❌ Translation strings আছে
✅/❌ Existing কিছু ভাঙেনি
✅/❌ Mobile responsive
```

---

## Security Rules (সবসময়)

- সব dynamic output: `esc_html()` / `esc_url()` / `esc_attr()`
- User-facing strings: `esc_html__( 'text', 'turbo-addons-elementor' )`
- Form submit: `wp_nonce_field()` + `wp_verify_nonce()`
- AJAX: `check_ajax_referer()` + `current_user_can('manage_options')` + `wp_send_json_success/error()`
- Input sanitize: `sanitize_text_field()` / `sanitize_key()` / `wp_unslash()`

---

## Project Structure (Quick Reference)

```
admin/
├── admin-page.php              ← Dashboard (tabs, sections)
├── assets/css/style.css        ← Dashboard styles
├── assets/js/admin-script.js   ← Dashboard JS (jQuery, tradAdmin.ajaxUrl, tradAdmin.nonce)
└── turbo-dashboard-offer-widget.php

widgets/                        ← Elementor widget files
assets/js/                      ← Widget JS files
assets/css/custom-css/          ← Widget CSS files
helper/helper.php               ← trad_get_widget_lists()
```

### Dashboard Tabs (admin-page.php)
| Tab ID | কী আছে |
|---|---|
| `#general-tab` | What's New, Templates slider, Review CTA, Video |
| `#elements-tab` | Widget toggle form |
| `#extension-tab` | Extension toggle form |
| `#proelements-tab` | Pro widget promo cards |
| `#premium-tab` | Upgrade page |

---

## Widget Development Rules

নতুন widget বানাতে হলে এই 4টা file/step:
1. `widgets/[name].php` — class `TRAD_Widget_[Name]` extends `\Elementor\Widget_Base`
2. `assets/js/[name].js` — দরকার হলে
3. `helper/helper.php` → `trad_get_widget_lists()` array-তে add
4. `turbo-addons-elementor.php` → default `$widgets` array-তে add

Pro feature হলে wrap করো:
```php
if ( defined( 'TURBO_ADDONS_PRO_VERSION' ) ) { }
```

---

## যা কখনো করবে না

- ❌ User approval ছাড়া implement শুরু করবে না
- ❌ Escape ছাড়া dynamic output print করবে না
- ❌ Nonce ছাড়া form/AJAX handle করবে না
- ❌ `trad_` prefix ছাড়া নতুন function বানাবে না
- ❌ Existing tab/section structure ভাঙবে না
- ❌ CSS-এ অতিরিক্ত `!important` ব্যবহার করবে না
