# Metki Custom (plugin)

This plugin is a safe place for Metki-specific functionality (shortcodes, REST endpoints, integrations).

## Shortcodes
- `[metki_test]` → Renders a simple "active" message.
- `[metki_echo text="Hola"]` → Echoes provided text.

## REST
- `GET /wp-json/metki/v1/ping` → Basic health check.

## OpenAI
A settings page is available at **WP Admin → Metki** to store an API key (server-side). We'll add server-side calls to OpenAI here later.