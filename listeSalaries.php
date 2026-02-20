<?php

require_once('header.html');
require_once("fonctions.php");


$lesContacts = getLesSalaries();
$nbSalarie = getNbSalaries();
$salaireMoyen = getSalarieMoyen();
$salaireMax = getSalarieMax();
$salaireMin = getSalarieMin();
$nbsalariesvr = getNbSalariesrv();
// var_dump($nbsalariesvr);
?>
<div class="container my-5">
<div class="row my-2">
  <h1>Liste de contacts</h1>
<div class="container ">
    <a href="ajoutcontact.php"
           class="btn btn-success float-end" >
          + Ajouter contact
        </a>
</div>
   </div>
  <table class="table table-hover">
      <th>id</th> 
      <th>nom</th>
      <th>prenom</th>
      <th>date-naissance</th>
      <th>date-embauche</th>
      <th>salaire</th>
      <th>service</th>
      <th>update</th>
      <th>delete</th>
    <?php foreach ($lesSalaries as $leSalarie): ?>    
      <tr>      
        <td><?= htmlspecialchars( $leSalarie['id']); ?></td> 
        <td><?= htmlspecialchars( $leSalarie['nom']); ?></td>  
        <td><?= htmlspecialchars($leSalarie['prenom']); ?></td>
        <td><?= htmlspecialchars( $leSalarie['date_naissance']); ?></td> 
        <td><?= htmlspecialchars( $leSalarie['date_embauche']); ?></td>
        <td><?= htmlspecialchars( $leSalarie['salaire']); ?></td>
        <td><?= htmlspecialchars( $leSalarie['service']); ?></td>

        <td>
          <a href="Updatfrom.php?id=<?= $leSalarie['id']?>" class="btn btn-primary">Update</a>
        </td>

        <!-- <td>
          <a href="deleteContact.php?id=<?= $leSalarie['id']?>" class="btn btn-danger">Supprimer</a>
        </td> -->


        <td>
        <a href="deleteContact.php?id=<?= $leSalarie['id']; ?>"
           class="btn btn-danger" 
           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce contact ?');">
            Supprimer
        </a>
    </td>


      




      </tr> 
    <?php endforeach; ?>
  </table>

<p>Nombre de salariés : <?= $nbSalarie ; ?></p>
<p>Salaire Moyen : <?= round($salaireMoyen,2); ?></p>
<p>Salaire Maximum : <?= $salaireMax; ?></p>
<p>Salaire Minimum : <?= $salaireMin; ?></p>
    <?php foreach ($nbsalariesvr as $unService): ?>    
<p>Nombre de salariés dans le service <?=$unService['service']?>: <?= $unService['nbs']; ?></p>
    <?php endforeach; ?>
</div>

<?php
require_once('footer.html');

?>
