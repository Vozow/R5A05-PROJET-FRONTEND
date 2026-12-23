</main>

<footer class="site-footer">
    <div class="footer-colonnes">
        <div>
            <h3>Navigation</h3>
            <?php foreach ($pages as $fichier => $libelle): ?>
                <a href="<?= $fichier ?>"><?= $libelle ?></a>
            <?php endforeach; ?>
        </div>
        <div>
            <h3>Crédits</h3>
            <a href="https://www.linkedin.com/in/ettarfaoui-abdelrahni/">Abdelrahni ETTARFAOUI</a>
            <a href="https://www.linkedin.com/in/ilyas-turmine/">Ilyas TURMINE</a>
            <a href="https://iut.univ-tlse3.fr">IUT Informatique de Toulouse</a>
            <a href="https://www.univ-tlse3.fr">Université de Toulouse</a>
        </div>
    </div>
    <p class="copyright">&copy; <?= date('Y') ?> IUT Informatique de Toulouse - Tous droits réservés.</p>
</footer>
</body>
</html>
