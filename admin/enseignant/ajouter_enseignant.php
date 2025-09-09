<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<div class="content">
    <h3>Enregistrement d'un enseignant</h3>

    <form method="post" action="traitement_enseignant.php" class="needs-validation" novalidate>
        <div class="mb-3">
            <label for="nom" class="form-label">Nom *</label>
            <input type="text" id="nom" name="nom" class="form-control" required>
            <div class="invalid-feedback">Veuillez entrer le nom.</div>
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom *</label>
            <input type="text" id="prenom" name="prenom" class="form-control" required>
            <div class="invalid-feedback">Veuillez entrer le prénom.</div>
        </div>

        <div class="mb-3">
            <label for="date_naissance" class="form-label">Date de naissance *</label>
            <input type="date" id="date_naissance" name="date_naissance" class="form-control" required>
            <div class="invalid-feedback">Veuillez entrer la date de naissance.</div>
        </div>

        <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone *</label>
            <input type="tel" id="telephone" name="telephone" class="form-control" required>
            <div class="invalid-feedback">Veuillez entrer le téléphone.</div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email *</label>
            <input type="email" id="email" name="email" class="form-control" required>
            <div class="invalid-feedback">Veuillez entrer un email valide.</div>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Enregistrer</button>
    </form>
</div>

<script>
// Bootstrap validation JS
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})();
</script>

<?php include("../footer.php"); ?>