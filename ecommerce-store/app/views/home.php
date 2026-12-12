<section class="store-home">
    <section class="home-intro" aria-labelledby="home-title">
        <h2 id="home-title">Shop Easy-Commerce</h2>
        <p>Browse furniture, electronics, gaming, and everyday essentials for your home.</p>
        <a href="index.php?page=catalog">Browse all products</a>
    </section>

    <?php if ($categories): ?>
        <section aria-labelledby="departments-title">
            <h2 id="departments-title">Shop by department</h2>
            <ul class="department-grid">
                <?php foreach ($categories as $category): ?>
                    <li>
                        <a href="index.php?page=catalog&amp;category=<?= (int) $category['category_id'] ?>">
                            <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>
</section>
