## Disable Comments

This WordPress mu-plugin removes all native comment functionality (UI, REST, XML-RPC) so editors cannot re-enable it accidentally.

### Features

- Strips comment and trackback support from every registered post type.
- Forces comment and ping status to remain closed.
- Hides legacy comments in templates by returning an empty array.
- Removes UI entry points such as the admin menu, admin bar icon, REST endpoints, and XML-RPC comment methods.

### Installation

1. Copy `disable-comments.php` to `wp-content/mu-plugins/`.
2. Flush caches/opcode caches if your environment requires it.
3. Log back into the dashboard; the Comments menu and comment forms disappear automatically.

### Recommended Enhancements

- Add hardening for comment feeds, dashboard widgets, and capability checks (see Suggestions section in repo).
- Introduce filters to allow selective re-enabling per post type when needed.

### Development

- Requires WordPress 5.0+.
- No external dependencies.
- Keep coding standards: no short echo tags, embrace WP hooks, and document changes in this README.
