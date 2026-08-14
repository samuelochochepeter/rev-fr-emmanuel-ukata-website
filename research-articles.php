<?php include 'includes/header.php'; ?>
<section class="about-hero-pro"><div class="container"><div class="about-kicker">Research Articles</div><h1>Research Articles</h1><p class="lead">Scholarly articles, journals, book chapters and academic contributions.</p></div></section>
<section class="py-5 bg-light"><div class="container"><div class="info-card"><h3>Articles</h3><div class="accordion" id="articlesAcc">
<?php
$articles = [
"Emmanuel Ukata. (2014). The Place of the Church in Africa and the Call for New Evangelization.",
"The Journal of African Theology. Vol 14: 127-b.",
"Thinking of the Other in Emmanuel Levinas: A Yardstick for African Brotherhood. Maryland Studies Vol. 13: 169-191. Emmanuel Ukata (2016).",
"Neither Do I Condemn You. Live Witness Journal. 11:37-46. Emmanuel Ukata (2018).",
"Curbing the Hate Speech Menace: Implications from Martin Buber’s Philosophy. Maryland Studies. Vol. 14: 90-103. Emmanuel Ukata (2019).",
"Evaluation of the Nigerian Oligarchy. Maryland Studies, An International Journal of Philosophy and African Studies. Vol. 16: 220-240. Emmanuel Ukata (2020).",
"John Locke’s Political Philosophy: A Panacea to Nigerian Politics. Vol. 18: 45-58. Emmanuel Ukata (2025).",
"Martin Buber on Dialogue, Oracle of Wisdom, Journal of Philosophy and African Affairs. Emmanuel Ukata (2025).",
"Ethical Responsibility Towards the Other in Paul Ricoeur’s Philosophy: From Selfhood to Solitude. APPON. Emmanuel Ukata (2025).",
"The Integrational Values of Transformational Leadership in Nigeria’s Educational System – Journal of Social Sciences (JOSSED), Imo State University, Owerri. Vol. 5 No. 2. Emmanuel Ukata (2025).",
"Transformational Leadership: A Catalyst for Nation-Building – Journal of Social Sciences (JOSSED), Imo State University, Owerri. Vol. 5 No. 2. Emmanuel Ukata.",
"Hans Jonas: The Imperative of Responsibility: In Search of an Ethics for the Technological Age, Aquinas Journal of Philosophy Books Chapters. Emmanuel Ukata (2015).",
"Relevance of Virtue to Human Work. Knowledge My Compass. 10-22. Emmanuel Ukata (2022).",
"The Parable of the Sower: Its Implications to the Nigerian Situation. Trends and Approaches to Multidisciplinary Issues in the Academia. 304-314. Emmanuel Ukata (2021).",
"The Institution of the Priesthood. 23-32. Emmanuel Ukata (2025). Mary, Mother of Courage: Reflections on Luke 1:26-38. Accepted Abstract, International Conference of Enlightenment in Wisdom and Knowledge, Claretian Institute of Philosophy, Nekede.",
"The Face of Nigerian Politics. Philosophy: The Ratio-stimulus for all Human Reasoning. Seminar on Philosophy in Education, Society and Human Development, Imo State University."
];
foreach($articles as $i=>$a): ?>
<div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button <?= $i?'collapsed':'' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#art<?= $i ?>">Article <?= $i+1 ?></button></h2><div id="art<?= $i ?>" class="accordion-collapse collapse <?= $i==0?'show':'' ?>" data-bs-parent="#articlesAcc"><div class="accordion-body"><?= htmlspecialchars($a) ?></div></div></div>
<?php endforeach; ?>
</div></div></div></section>
<?php include 'includes/footer.php'; ?>
