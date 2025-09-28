
  
  function verifyCmd(prm){
    date = document.getElementById('dc' + prm).value;
    nom = document.getElementById('nc' + prm).value;

    if(date == ""){
        alert("date obligatoire")
        return false;
    }

    if(nom == ""){
        alert("nom obligatoire");
        return false;
    }

    return true;
  }
  