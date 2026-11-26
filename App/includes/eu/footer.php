<footer class="footer01">
    <div>
        <div>
            <a href="<?= url("/eu") ?>" title="Joan Matrix Artxiboaren hasierara">
                <img src="<?= asset("favicon.svg") ?>" width="36" height="36" alt="" />
                <strong>Matrix Artxiboa</strong>
            </a>
            <p>Saga ezagutzeko gida, Neoren lehen erabakitik simulaziora itzultzen den arte.</p>
        </div>
        <nav aria-labelledby="footer01-nav-eu">
            <h2 id="footer01-nav-eu">Arakatu</h2>
            <?php require app_path("includes/eu/enlaces.php"); ?>
        </nav>
        <div>
            <h2>Parte hartu</h2>
            <p>Bidali sagari buruzko galderak, iritziak edo zuzenketak.</p>
            <a href="<?= url("/eu/kontaktua") ?>" title="Ireki harremanetarako formularioa">Idatzi guri <span aria-hidden="true">↗</span></a>
        </div>
    </div>
    <div>
        <p>Matrix sagari buruzko artxibo editorial independentea.</p>
        <a href="<?= url("/showroom") ?>" title="Ikusi proiektuko baliabideen katalogoa">Baliabideen katalogoa <span aria-hidden="true">↗</span></a>
    </div>
</footer>
