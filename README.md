# Laravel AI Content Writer: Keyword to Blog Post Sketch

A Laravel sketch: enter a keyword, tone, and length, and save a model generated markdown blog post.

Write-up with honest limits: https://muhammadrauf.com/laravel-ai-content-writer-keyword-blog-post/

## Honest scope first

This is one controller, one model, and three authenticated routes, not a finished SaaS. Authenticated routes and Eloquent storage are the right start. The rest needs building before any article is published from it.

- Three inputs are not a content brief: keyword, tone, and length only, with tone and length accepted as free text and interpolated into the prompt. No search intent, audience, angle, evidence, internal link targets, or questions to answer.
- SEO-optimized is a claim the code never cashes: no keyword research, heading plan, slug, meta title or description, excerpt, categories, internal links, images, schema, or duplication check. The saved title is Blog plus the typed keyword. The show view is missing, so markdown rendering and escaping are unknown.
- The timeout the requirements document predicted: the README claims asynchronous queue generation, but the controller calls the model synchronously inside the web request. No job, status field, polling, retry, or idempotency. A slow generation is a failed request, possibly after tokens were billed. Hardcoded older model, no output token cap, timeout, throttling, quota, or usage record. Provider errors return raw exception text.
- Signed in is not the same as yours: routes sit behind auth middleware, credit for that, but the show route has no ownership check, so any signed in user can read any post by sequential id. Store falls back to mock user id one if unauthenticated. User id is mass assignable, the user model is not committed, and there is no edit, delete, list, or export.
- No editor, no evidence, no second draft: no draft status, outline approval, fact check, sources, plagiarism check, or human review. Invented products, prices, and statistics save with a success message.
- The SaaS around the prompt is missing: dashboard, create, show, and welcome views, base controller, artisan, bootstrap, configuration, environment example, migrations, auth scaffolding, lockfile, and tests are absent. The front controller requires a bootstrap file that is not committed.
- The old README setup example contained a key shaped value; it is removed here, and if it was ever real it must be revoked and rotated. The requirements document contains a backdating commit strategy. It was not followed: dates in the release and changelog are labelled honestly and nothing is backdated.

## What is in the code

- Content controller with create form, synchronous generation and save, and show actions.
- Post model with title, content, and user id fillable, and a user relation.
- Authenticated web routes for create, store, and show.

## Installation

The committed code cannot assemble until the missing Laravel shell, base controller, views, migrations, user model, auth scaffolding, and environment example are added, or the classes are copied into an existing Laravel application. The intended local flow is:

```bash
git clone https://github.com/muhammadrauf786/Laravel-AI-Content-Writer.git
cd Laravel-AI-Content-Writer
composer install
```

Keep it local until ownership policies, queued generation, a real brief, and an editorial layer exist. Never publish generated output without human fact checking and editing.

## Configuration

Environment variable names referenced by the code and setup:

- `OPENAI_API_KEY`

No environment example or boot time validation is committed. Use placeholders only in documentation, never a real secret or key.

## Testing

No test suite is committed. Before real use, add tests for cross user access, tone and length allowlists, injection through form fields, provider timeouts, double submits, empty or malformed model replies, and safe markdown rendering.

Dependencies, Laravel, sign in, and models were not run in the 27 December 2026 check. This README is based on a static trace of the committed source.

## Build order

1. Ship the shell, views, migrations, user model, auth scaffolding, environment example, lockfile, tests.
2. Ownership policies on every post, scoped queries, remove the mock user fallback.
3. Tone and length allowlists, output token cap, timeouts, throttling, quotas, usage records.
4. Queued generation with status, idempotency, and retries.
5. Real brief with intent, audience, evidence, internal links, outline approval.
6. Editorial layer: draft status, editor, fact check, slug, meta, safe markdown rendering.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Sample briefs only in issues and tests, never secrets or keys.

## License

MIT, see [LICENSE](LICENSE).
