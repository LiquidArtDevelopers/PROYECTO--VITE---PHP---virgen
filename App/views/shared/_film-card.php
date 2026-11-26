<article class="art17">
    <a href="<?= url($filmBase . "/" . $filmId) ?>">
        <figure>
            <img
                src="<?= asset("assets/img/views/film-" . $filmId . ".webp") ?>"
                width="960"
                height="540"
                alt=""
                loading="lazy"
                decoding="async"
            />
            <figcaption><?= e($card["year"]) ?></figcaption>
        </figure>
        <div>
            <h3><?= e($card["title"]) ?></h3>
            <p><?= e($card["summary"]) ?></p>
            <span aria-hidden="true">↗</span>
        </div>
    </a>
</article>
