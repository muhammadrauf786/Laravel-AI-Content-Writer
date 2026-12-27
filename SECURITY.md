# Security Policy

Supported version: v0.1.0, the initial public release.

The show route has no ownership check, so any signed in user can read any post by id. Tone and length are free text interpolated into the prompt, generation is synchronous with no token cap, throttling, or quota, provider errors return raw exception text, and markdown rendering is unknown because views are missing. Do not run this for real users until ownership policies, limits, queued generation, and safe rendering are built.

Report vulnerabilities through the repository issue tracker, or contact the maintainer through https://muhammadrauf.com/ai-solutions/ for sensitive reports. Never post secrets or keys in an issue.
