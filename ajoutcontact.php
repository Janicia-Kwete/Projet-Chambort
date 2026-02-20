<?php
require_once('header.html');
require_once("fonctions.php");
?>

<!-- formulaire de contact-->
        <div class="col-md-7 my-5">
          <div class="row justify-content-center">
            <div class="col-lg-9">
              <form
                id="contact-form"
                method="get"
                action="contact.php"
                style="max-width: 500px"
                class="mx-auto"
              >
                <h2 class="mb-3">Ajout</h2>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="name" class="form-label">Nom</label>
                    <input
                      type="text"
                      class="form-control"
                      id="name"
                      name="name"
                      required
                    />
                  </div>
                  <div class="col-md-6">
                    <label for="surname" class="form-label">Prénom</label>
                    <input
                      type="text"
                      class="form-control"
                      id="surname"
                      name="surname"
                      required
                    />
                  </div>
                  
                  <div class="col-md-6">
                    <label for="sujet" class="form-label"
                      >Date Naissance</label
                    >
                    <input
                      type="date"
                      class="form-control"
                      id="naissance"
                      name="naissance"
                      required
                    />
                  </div>
                  <div class="col-md-6">
                    <label for="sujet" class="form-label"
                      >Date Embauche</label
                    >
                    <input
                      type="date"
                      class="form-control"
                      id="embauche"
                      name="embauche"
                      required
                    />
                  </div>


                  <div class="col-md-6">
                    <label for="sujet" class="form-label"
                      >Salaire</label
                    >
                    <input
                      type="number"
                      class="form-control"
                      id="salaire"
                      name="salaire"
                      min=0
                      step=1
                      required
                    />
                  </div>


                  <div class="col-12">
                     <div class="form-group">
                        <label for="sel1">Service</label>
                        <select class="form-control" id="sel1" name="sujet" required>
                            <option value="">--Choisissez votre service--</option>
                            <option value="hôtel">Commercial</option>
                            <option value="restaurant">Comptable</option>
                            <option value="réservations">Entretien</option>
                            <option value="réservations">Cuisine</option>

                            <option>Autres</option>
                        </select>
                     </div> 
                  </div>
                  <div class="col-12">
                    <div class="row justify-content-md-end">
                      <div class="col-md-6">
                        <button
                          type="submit"
                          class="btn btn-dark w-100 fw-bold"
                        >
                          Envoyer
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>



        <div class="container my-5">
      <p>Copyright &copy; Mon application 2026</p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="main.js"></script>
  </body>
</html>
      