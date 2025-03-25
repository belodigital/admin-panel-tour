# Admin Panel Tour

**Admin Panel Tour** is a WordPress plugin that allows you to create interactive guided tours inside the WordPress admin panel. Perfect for onboarding new users, training team members, and guiding clients through custom workflows.

> ⚠️ **Warning: Commercial Use Requires a License**
>
> This plugin includes [Introjs](https://introjs.com), which is only free for non-commercial use.
> To use this plugin in a **commercial** project or client site, you must purchase a valid license from [introjs.com](https://introjs.com).

## 🚀 Features

- Create multi-step interactive tours
- Target specific admin pages (e.g., Dashboard, Posts)
- Customize the tooltip content, position, and sequence
- Role-based permissions
- Toolbar buttons to start tours at anytime
- Automatically start tours for first-time users

## 📦 Installation

1. Download or clone this repository.
2. Upload the plugin folder to `/wp-content/plugins/admin-panel-tour/`
3. Activate the plugin via the WordPress dashboard.
4. Go to **Settings > APTO Settings** to configure access.
5. Use the **APTO Tours** post type to create your walkthroughs.

## 🛠 Usage

Each tour consists of:
- A target admin page (for example `index.php` or `edit.php`)
- One or more steps, each targeting a specific element or not
- Custom tooltip text, positioning, and labels

Tours will start automatically for new users (if enabled), or manually via the admin toolbar.

## 🧑‍💻 Development

This plugin was developed by [Belo Digital](https://www.belodigital.com/) using vanilla PHP and JS and using [Introjs](https://introjs.com/).

### Folder Structure
- `includes/`: Hooks, permissions, helpers
- `assets/`: JavaScript & CSS
- `readme.txt`: WordPress.org plugin metadata
- `README.md`: GitHub readme (this file)

## 📄 License

GPLv2 or later — see [`LICENSE`](LICENSE)

## 🙏 Feedback & Support

Send feedback at [belodigital.com](https://www.belodigital.com/)
