<?php
template('header', [
    'title' => 'Boite à outils • Code césar',
]);
?>

<section id="homepage" class="homepage">
    <div class="container">
        <div class="section-title">
            <h2>Coder ou décoder un texte à l'aide du Code César</h2>
        </div>

        <div class="row">
            <figure class="bg-light rounded p-3">
                <blockquote>
                    <p>
                        Le code César est une méthode de cryptage qui consiste à décaler chaque lettre de l'alphabet d'un certain rang.
                    </p>
                    <p>
                        Le code César consiste à substituer une lettre par une autre un plus loin dans l'alphabet.
                    </p>
                </blockquote>
                <figcaption><cite><a href="https://calculis.net/code-cesar">Calculis.net</a></cite></figcaption>
            </figure>
        </div>

        <div class="row justify-content-around">

            <!-- CHIFFRER -->
            <fieldset class="col-5 mt-4">
                <legend>Chiffrer</legend>

                <form action="" method="POST" name="cesar_encrypt">
                    <div class="form-group row">

                        <div class="col-12">
                            <label for="clear_encrypt">Le texte à chiffrer</label>
                            <textarea id="clear_encrypt" name="clear" rows="10" class="form-control" required></textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <label for="key_encrypt">Clé</label>
                            <input id="key_encrypt" name="key" type="number" class="form-control" required>
                        </div>

                        <div class="col-12 mt-4">
                            <label>Résultat</label>
                            <p id="result_encrypt"></p>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Chiffrer</button>
                </form>
            </fieldset>

            <!-- DÉCHIFFRER -->
            <fieldset class="col-5 mt-4">
                <legend>Déchiffrer</legend>

                <form action="" method="POST" name="cesar_decrypt">
                    <div class="form-group row">

                        <div class="col-12">
                            <label for="result_decrypt">Le texte à déchiffrer</label>
                            <textarea id="result_decrypt" name="result" rows="10" class="form-control" required></textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <label for="key_decrypt">Clé</label>
                            <input id="key_decrypt" name="key" type="number" class="form-control" required>
                        </div>

                        <div class="col-12 mt-4">
                            <label>Résultat</label>
                            <p id="clear_decrypt"></p>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Déchiffrer</button>
                </form>
            </fieldset>

        </div>
    </div>
</section>

<script>
window.addEventListener('load', () => {

    for (let form of document.forms) {

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const formData = new FormData(event.target).entries();

            const response = await fetch('/api/post', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(
                    Object.assign(Object.fromEntries(formData), {
                        form: event.target.name
                    })
                )
            });

            const result = await response.json();

            let field = Object.keys(result.data)[0];

            event.target.querySelector(`#${field}_${event.target.name.split('_')[1]}`).innerHTML =
                result.data[field];
        });
    }
});
</script>

<?php template('footer'); ?>