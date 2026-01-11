<?php
template('header', array(
    'title' => 'Boite à outils • Pourcentage',
));
?>

<section id="homepage" class="homepage">
    <div class="container">
        <div class="section-title">
            <h2>Calcul de pourcentage</h2>
            <p>La calculatrice de pourcentage vous permet de calculer facilement le pourcentage de n’importe quel chiffre.</p>
        </div>

        <div class="row">

            <!-- FORMULAIRE 1 : Calculer la quantité -->
            <fieldset class="col-12 mt-4">
                <legend>Calculer la quantité</legend>
                <form action="" method="POST" name="percent">
                    <div class="form-group row">

                        <div class="col-2">
                            <label for="percent_qte_percent" hidden>Pourcentage</label>
                            <div class="input-group">
                                <input id="percent_qte_percent" name="percent" type="text" class="form-control" required value="50">
                                <div class="input-group-append">
                                    <div class="input-group-text">%</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-2">
                            <label for="percent_qte_of" hidden>Nombre</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">de</div>
                                </div>
                                <input id="percent_qte_of" name="of" type="text" class="form-control" required value="50">
                            </div>
                        </div>

                        <div class="d-inline-flex align-items-center">
                            <span class="ver">=</span>
                        </div>

                        <div class="col-3">
                            <label for="percent_qte_result" hidden>Résultat</label>
                            <div class="input-group">
                                <input id="percent_qte_result" name="result" type="text" class="form-control" readonly>
                            </div>
                        </div>

                        <div class="col">
                            <button type="submit" class="btn btn-primary btn-block">Calculer</button>
                        </div>
                    </div>
                </form>
            </fieldset>

            <!-- FORMULAIRE 2 : Calculer le nombre initial -->
            <fieldset class="col-12 mt-4">
                <legend>Calculer le nombre initial</legend>
                <form action="" method="POST" name="percent">
                    <div class="form-group row">

                        <div class="col-2">
                            <label for="percent_initial_result" hidden>Nombre</label>
                            <div class="input-group">
                                <input id="percent_initial_result" name="result" type="text" class="form-control" required value="10">
                            </div>
                        </div>

                        <div class="d-inline-flex align-items-center">
                            <span class="ver">est le</span>
                        </div>

                        <div class="col-2">
                            <label for="percent_initial_percent" hidden>Pourcentage</label>
                            <div class="input-group">
                                <input id="percent_initial_percent" name="percent" type="text" class="form-control" required value="10">
                                <div class="input-group-append">
                                    <div class="input-group-text">%</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-inline-flex align-items-center">
                            <span class="ver">de</span>
                        </div>

                        <div class="col-3">
                            <label for="percent_initial_of" hidden>Résultat</label>
                            <div class="input-group">
                                <input id="percent_initial_of" name="of" type="text" class="form-control" readonly>
                            </div>
                        </div>

                        <div class="col">
                            <button type="submit" class="btn btn-primary btn-block">Calculer</button>
                        </div>
                    </div>
                </form>
            </fieldset>

            <!-- FORMULAIRE 3 : Calculer le pourcentage -->
            <fieldset class="col-12 mt-4">
                <legend>Calculer le pourcentage</legend>
                <form action="" method="POST" name="percent">
                    <div class="form-group row">

                        <div class="col-2">
                            <label for="percent_calc_of" hidden>Nombre</label>
                            <div class="input-group">
                                <input id="percent_calc_of" name="of" type="text" class="form-control" required>
                            </div>
                        </div>

                        <div class="d-inline-flex align-items-center">
                            <span class="ver">est le</span>
                        </div>

                        <div class="col-2">
                            <label for="percent_calc_percent" hidden>Pourcentage</label>
                            <div class="input-group">
                                <input id="percent_calc_percent" name="percent" type="text" class="form-control" readonly>
                                <div class="input-group-append">
                                    <div class="input-group-text">%</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-inline-flex align-items-center">
                            <span class="ver">de</span>
                        </div>

                        <div class="col-3">
                            <label for="percent_calc_result" hidden>Résultat</label>
                            <div class="input-group">
                                <input id="percent_calc_result" name="result" type="text" class="form-control" required>
                            </div>
                        </div>

                        <div class="col">
                            <button type="submit" class="btn btn-primary btn-block">Calculer</button>
                        </div>
                    </div>
                </form>
            </fieldset>

        </div>
    </div>
</section>

<script>
window.addEventListener('load', () => {

    // On ne cible que les formulaires de pourcentage
    let forms = document.querySelectorAll('form[name="percent"]');

    for (let form of forms) {

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const formData = new FormData(event.target).entries();

            const response = await fetch('/api/post', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(
                    Object.assign(Object.fromEntries(formData), { form: event.target.name })
                )
            });

            const result = await response.json();

            // On récupère le nom du champ renvoyé par l'API (result, of ou percent)
            let inputName = Object.keys(result.data)[0];

            // On met à jour le champ qui a ce name dans CE formulaire
            let targetField = event.target.querySelector('input[name="' + inputName + '"]');

            if (targetField) {
                targetField.value = result.data[inputName];
            }
        });
    }
});
</script>

<?php template('footer'); ?>
