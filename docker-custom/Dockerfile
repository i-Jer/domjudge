# Custom DOMserver image: official domjudge/domserver:9.0.1 plus our webapp changes
#  - problemset hidden from anonymous visitors unless enabled per contest
#  - scoreboard team names capped (~32ch) with fade-out
#
# Build from the repository root:
#   docker build -f docker-custom/Dockerfile -t domserver-custom:9.0.1 .
#
# Everything else (entrypoint, start scripts, env vars, volumes, ports) is
# inherited unchanged from the official image, so run it exactly as the
# official one. The new DB column is added by the migration that the
# image start script (50-domjudge.sh) applies automatically on startup.
FROM domjudge/domserver:9.0.1

ARG WEBAPP=/opt/domjudge/domserver/webapp

COPY webapp/src/        ${WEBAPP}/src/
COPY webapp/templates/  ${WEBAPP}/templates/
COPY webapp/migrations/ ${WEBAPP}/migrations/
COPY webapp/public/style_domjudge.css ${WEBAPP}/public/style_domjudge.css
