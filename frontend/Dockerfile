FROM nginx:alpine

ENV PORT=80

COPY default.conf.template /etc/nginx/templates/default.conf.template

COPY docker-entrypoint.d/40-config-js.sh /docker-entrypoint.d/40-config-js.sh
RUN chmod +x /docker-entrypoint.d/40-config-js.sh

COPY index.html styles.css script.js config.js /usr/share/nginx/html/

EXPOSE 80
