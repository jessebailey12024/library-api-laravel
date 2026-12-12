FROM nginx:alpine

# Replace the whole nginx.conf (so it contains events and http blocks)
COPY nginx.conf /etc/nginx/nginx.conf

# nginx:alpine has no curl; wget is available. Checks that nginx serves a static file.
HEALTHCHECK --interval=10s --timeout=3s --start-period=5s --retries=3 \
    CMD wget -q --spider http://127.0.0.1/test_client.html || exit 1
