function verifierChamps() {
  const prix = document.getElementById("pr").value;
  const description = document.getElementById("desc").value;
  const type = document.getElementById("t").value;
  const nomProduit = document.getElementById("np").value;
  const url = document.getElementById("url").value;

  if (!Number.isInteger(Number(prix)) || Number(prix) <= 0) {
    alert("Le prix doit être un entier positif.");
    return false;
  }

  if (!nomProduit.trim()) {
    alert("Le nom du produit ne peut pas être vide.");
    return false;
  }

  if (!description.trim()) {
    alert("La description ne peut pas être vide.");
    return false;
  }

  if (!type.trim()) {
    alert("Le type ne peut pas être vide.");
    return false;
  }

  if (!url.trim()) {
    alert("L'URL ne peut pas être vide.");
    return false;
  }

  alert("Tous les champs sont valides !");
  return true;
}








function verifierChamps2(prm) {
  const prix = document.getElementById("pr" + prm).value;
  const description = document.getElementById("desc" + prm).value;
  const type = document.getElementById("t" + prm).value;
  const nomProduit = document.getElementById("np" + prm).value;
  const url = document.getElementById("url" + prm).value;

  if (!Number.isInteger(Number(prix)) || Number(prix) <= 0) {
    alert("Le prix doit être un entier positif.");
    return false;
  }

  if (!nomProduit.trim()) {
    alert("Le nom du produit ne peut pas être vide.");
    return false;
  }

  if (!description.trim()) {
    alert("La description ne peut pas être vide.");
    return false;
  }

  if (!type.trim()) {
    alert("Le type ne peut pas être vide.");
    return false;
  }

  if (!url.trim()) {
    alert("L'URL ne peut pas être vide.");
    return false;
  }

  return true;
}
