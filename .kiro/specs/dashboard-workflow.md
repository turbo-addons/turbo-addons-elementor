# Dashboard Feature Development — Agent Workflow Spec

## এই ফাইলের উদ্দেশ্য

যখনই Turbo Addons Elementor plugin-এর **WordPress Admin Dashboard**-এ কোনো নতুন feature add বা update করতে বলা হবে, Amazon Q অবশ্যই নিচের **Kiro-style 4-step flow** follow করবে। কোনো step skip করা যাবে না।

---

## Dashboard Architecture (সংক্ষেপ)

```
admin/
├── admin-page.php                  ← Main dashboard (tabs, sections, HTML)
├── assets/
│   ├── css/style.css               ← সব dashboard styles
│   └── js/admin-script.js          ← সব dashboard JS/interactions
└── turbo-dashboard-offer-widget.php ← WP dashboard widget (offer/news)

Tabs in admin-page.php:
  #general-tab       → Dashboard (what's new, templates, review CTA, video)
  #elements-tab      → Widget toggle list (enable/disable widgets)
  #extension-tab     → Extension toggle list
  #proelements-tab   → Pro widgets promotion list
  #premium-tab       → Go Premium page (hero, features, testimonials, CTA)
```

---

## ⚡ Mandatory 4-Step Kiro Flow

### STEP 1 — REQUIREMENTS (বোঝো)

User-এর request পড়ে নিচের প্রশ্নগুলোর উত্তর বের করো:

```
- কোন tab বা section-এ কাজ করতে হবে?
- নতুন feature নাকি existing কিছু update?
- কোন files touch হবে? (PHP / CSS / JS)
- কোনো AJAX দরকার আছে?
- Free-only নাকি Pro conditional?
- কোনো external API বা data দরকার?
```

যদি কোনো কিছু unclear থাকে — implement করার আগে user-কে জিজ্ঞেস করো।

---

### STEP 2 — SPEC (লেখো)

Implement করার আগে নিচের format-এ একটা mini-spec chat-এ দেখাও এবং user-এর approval নাও:

```
## Spec: [Feature Name]

**কী করব:**
[এক বা দুই লাইনে কাজের সারসংক্ষেপ]

**কোথায় করব:**
- File: [file path]
- Section: [tab name / function name / line range]

**কী পরিবর্তন হবে:**
- [ ] [PHP change]
- [ ] [CSS change]
- [ ] [JS change]

**যা করব না / যা ছুঁব না:**
- [list of untouched areas]

এগিয়ে যাব? (হ্যাঁ বললে implement করব)
```

---

### STEP 3 — IMPLEMENT (করো)

User approve করলে তবেই implement করো। নিচের rules মেনে চলো:

**PHP (admin-page.php)**
- Function prefix: `trad_` / `turbo_addons_`
- সব output: `esc_html()`, `esc_url()`, `esc_attr()` দিয়ে escape করো
- User-facing strings: `esc_html__( 'text', 'turbo-addons-elementor' )` ব্যবহার করো
- Form submit: `wp_nonce_field()` + `wp_verify_nonce()` অবশ্যই থাকবে
- AJAX: `wp_ajax_` hook + `check_ajax_referer()` + `current_user_can('manage_options')`
- নতুন tab যোগ করলে: sidebar `<li>` + content `<div>` দুটোই add করো

**CSS (admin/assets/css/style.css)**
- Class prefix: `trad-` ব্যবহার করো
- Existing class pattern follow করো
- Mobile responsive করো (`@media` যোগ করো যদি দরকার হয়)
- নতুন section-এর style file-এর শেষে append করো

**JS (admin/assets/js/admin-script.js)**
- jQuery ব্যবহার করো (already enqueued)
- `$(document).ready()` এর ভেতরে রাখো
- AJAX call: `tradAdmin.ajaxUrl` + `tradAdmin.nonce` ব্যবহার করো (already localized)
- নতুন tab যোগ হলে: tab switching logic-এ নতুন tab-এর data-tab value add করো

---

### STEP 4 — VERIFY (চেক করো)

Implement করার পর নিচের checklist নিজে check করো এবং user-কে জানাও:

```
✅ / ❌  PHP syntax error নেই
✅ / ❌  সব output properly escaped
✅ / ❌  Nonce verification আছে (যদি form/AJAX থাকে)
✅ / ❌  Translation strings আছে
✅ / ❌  CSS class prefix `trad-` দিয়ে শুরু
✅ / ❌  Existing tab/section কিছু ভাঙেনি
✅ / ❌  Mobile-এ দেখতে ঠিক হবে
```

---

## Dashboard Sections — Quick Reference

| Section | Location in admin-page.php | কী আছে |
|---|---|---|
| Top Banner | `#turbo-dashboard-navbar` | Upgrade CTA + H&F plugin promo |
| What's New | `.trad-dashboard-sec-one-left` | Version changelog list |
| Latest Templates | `.trad-dashboard-sec-one-right` | API-driven template slider |
| Review CTA | `.trad-review-cta-wrap` | 5-star review request |
| Info Cards | `.trad-info-cards-grid` | Docs, Upgrade, Other plugins |
| Video Section | `#trad-watch-guide-video` | YouTube embed + checklist |
| Elements Tab | `#elements-tab` | Widget toggle form |
| Extension Tab | `#extension-tab` | Extension toggle form |
| Pro Elements Tab | `#proelements-tab` | Pro widget promo cards |
| Premium Tab | `#premium-tab` | Full upgrade page |

---

## Common Patterns — Copy করে ব্যবহার করো

### নতুন Sidebar Tab যোগ করা
```php
// admin-page.php → sidebar ul-এ
<li class="trad-tab-link tab-link" data-tab="new-tab">
    <a href="#"><?php esc_html_e('Tab Name', 'turbo-addons-elementor'); ?></a>
</li>

// content div-এ
<div id="new-tab" class="trad-tab-content tab-content <?php echo $current_tab === 'new-tab' ? 'active' : ''; ?>">
    <!-- content -->
</div>
```

### নতুন Dashboard Section যোগ করা
```php
<div class="trad-[section-name]-wrap">
    <div class="trad-[section-name]-inner">
        <h3><?php esc_html_e( 'Section Title', 'turbo-addons-elementor' ); ?></h3>
        <!-- content -->
    </div>
</div>
```

### AJAX Handler যোগ করা
```php
// admin-page.php-এ
function trad_ajax_[action_name]() {
    check_ajax_referer( 'trad_[action]_nonce', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( 'Unauthorized', 403 );
    }
    // logic
    wp_send_json_success( $data );
}
add_action( 'wp_ajax_trad_[action_name]', 'trad_ajax_[action_name]' );
```

### JS-এ AJAX Call
```js
// admin-script.js-এ
$.post(tradAdmin.ajaxUrl, {
    action: 'trad_[action_name]',
    nonce: tradAdmin.nonce,
    // data
}, function(response) {
    if (response.success) {
        // handle success
    }
});
```

---

## যা কখনো করব না

- ❌ User approval ছাড়া implement শুরু করব না
- ❌ Existing tab বা section-এর HTML structure ভাঙব না
- ❌ `trad_` prefix ছাড়া নতুন function বানাব না
- ❌ Output escape ছাড়া কোনো dynamic data print করব না
- ❌ Nonce ছাড়া form submit বা AJAX handle করব না
- ❌ CSS-এ `!important` অতিরিক্ত ব্যবহার করব না
- ❌ `admin-page.php`-এর বাইরের files (widgets/, helper/) dashboard কাজে touch করব না — যদি না explicitly বলা হয়
