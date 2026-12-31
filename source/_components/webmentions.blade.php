{{--
    Likes, reposts and replies from Bluesky and Mastodon, sent by Bridgy to webmention.io.
    Fetched in the browser so new interactions appear without a rebuild. Both the bare
    and www URL are queried, since links to a post get shared either way.
--}}
@php
    $mentionPath    = $page->getPath();
    $mentionTargets = [
        'https://matthewtrask.com' . $mentionPath,
        'https://www.matthewtrask.com' . $mentionPath,
    ];
@endphp

<section id="webmentions" class="hidden mt-16 pt-10 border-t border-gray-100 dark:border-gray-900"
         data-targets="{{ implode(' ', $mentionTargets) }}" aria-label="Reactions from the web">

    <div data-wm="likes" class="hidden mb-8">
        <h2 class="font-mono text-[11px] uppercase tracking-widest text-gray-500 dark:text-gray-400 mb-3">
            <span data-wm-count></span> likes
        </h2>
        <div data-wm-list class="flex flex-wrap gap-1.5"></div>
    </div>

    <div data-wm="reposts" class="hidden mb-8">
        <h2 class="font-mono text-[11px] uppercase tracking-widest text-gray-500 dark:text-gray-400 mb-3">
            <span data-wm-count></span> reposts
        </h2>
        <div data-wm-list class="flex flex-wrap gap-1.5"></div>
    </div>

    <div data-wm="replies" class="hidden mb-8">
        <h2 class="font-mono text-[11px] uppercase tracking-widest text-gray-500 dark:text-gray-400 mb-5">
            <span data-wm-count></span> replies
        </h2>
        <ol data-wm-list class="space-y-6"></ol>
    </div>

    <p class="font-mono text-[12px] text-gray-500 dark:text-gray-400">
        Share this post on
        <a href="https://bsky.app/intent/compose?text={{ urlencode($page->title . ' ' . $mentionTargets[0]) }}" class="text-cyan-600 dark:text-cyan-400 hover:underline underline-offset-2">Bluesky</a>
        or
        <a href="https://phpc.social/share?text={{ urlencode($page->title . ' ' . $mentionTargets[0]) }}" class="text-cyan-600 dark:text-cyan-400 hover:underline underline-offset-2">Mastodon</a>,
        and likes, reposts and replies show up here.
    </p>
</section>

<script>
(function () {
    const root = document.getElementById('webmentions');
    if (!root) return;

    const params = new URLSearchParams({ 'per-page': '200', 'sort-dir': 'up' });
    root.dataset.targets.split(' ').forEach((t) => params.append('target[]', t));

    const network = (url) => {
        try {
            const host = new URL(url).hostname;
            if (host.endsWith('bsky.app') || host.endsWith('brid.gy')) return 'Bluesky';
            return 'Mastodon';
        } catch (e) { return ''; }
    };

    const avatar = (entry, size) => {
        const author = entry.author || {};
        const link = document.createElement('a');
        link.href = author.url || entry.url;
        link.title = (author.name || 'Someone') + (network(entry.url) ? ' on ' + network(entry.url) : '');
        link.rel = 'nofollow noopener';
        link.className = 'block flex-shrink-0';

        if (author.photo) {
            const img = document.createElement('img');
            img.src = author.photo;
            img.alt = author.name || '';
            img.loading = 'lazy';
            img.width = size;
            img.height = size;
            img.className = 'rounded-full bg-gray-200 dark:bg-gray-800 object-cover';
            img.style.width = img.style.height = size + 'px';
            link.appendChild(img);
        } else {
            link.textContent = (author.name || '?').charAt(0).toUpperCase();
            link.className += ' rounded-full bg-gray-200 dark:bg-gray-800 text-gray-600 dark:text-gray-300 font-mono text-[12px] flex items-center justify-center';
            link.style.width = link.style.height = size + 'px';
        }
        return link;
    };

    const fill = (key, entries, render) => {
        if (!entries.length) return false;
        const block = root.querySelector(`[data-wm="${key}"]`);
        block.querySelector('[data-wm-count]').textContent = entries.length;
        const list = block.querySelector('[data-wm-list]');
        entries.forEach((e) => list.appendChild(render(e)));
        block.classList.remove('hidden');
        return true;
    };

    const reply = (entry) => {
        const author = entry.author || {};
        const li = document.createElement('li');
        li.className = 'flex gap-3';
        li.appendChild(avatar(entry, 36));

        const body = document.createElement('div');
        body.className = 'min-w-0';

        const meta = document.createElement('p');
        meta.className = 'font-mono text-[12px] text-gray-500 dark:text-gray-400 mb-1';
        const name = document.createElement('a');
        name.href = author.url || entry.url;
        name.rel = 'nofollow noopener';
        name.className = 'text-gray-900 dark:text-gray-100 font-medium hover:underline underline-offset-2';
        name.textContent = author.name || 'Someone';
        meta.appendChild(name);

        const when = entry.published || entry['wm-received'];
        const source = document.createElement('a');
        source.href = entry.url;
        source.rel = 'nofollow noopener';
        source.className = 'hover:underline underline-offset-2';
        source.textContent = ' · ' + network(entry.url) + (when ? ' · ' + new Date(when).toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' }) : '');
        meta.appendChild(source);

        const text = document.createElement('p');
        text.className = 'font-serif text-[15px] text-gray-800 dark:text-gray-200 leading-relaxed break-words';
        text.textContent = (entry.content && entry.content.text) || '';

        body.appendChild(meta);
        body.appendChild(text);
        li.appendChild(body);
        return li;
    };

    fetch('https://webmention.io/api/mentions.jf2?' + params.toString())
        .then((r) => (r.ok ? r.json() : { children: [] }))
        .then((data) => {
            const seen = new Set();
            const items = (data.children || []).filter((e) => {
                const id = e['wm-source'] || e.url;
                if (seen.has(id)) return false;
                seen.add(id);
                return true;
            });
            const by = (prop) => items.filter((e) => e['wm-property'] === prop);

            const shown = [
                fill('likes', by('like-of'), (e) => avatar(e, 28)),
                fill('reposts', by('repost-of'), (e) => avatar(e, 28)),
                fill('replies', by('in-reply-to').concat(by('mention-of')), reply),
            ].some(Boolean);

            if (shown) root.classList.remove('hidden');
        })
        .catch(() => {});
})();
</script>
