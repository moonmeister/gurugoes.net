# Traditional WP dev environment

Port of the headless Astro front end to a classic PHP theme (`theme/guru-goes`).

```bash
docker compose up -d
./scripts/setup.sh              # installs WP, activates theme, imports content from cms.gurugoes.net
cd theme/guru-goes && npm i && npm run dev   # Tailwind watch (Node 22+)
```

Site: http://localhost:8888 · Admin: /wp-admin (admin / admin) · Reset: `docker compose down -v`
