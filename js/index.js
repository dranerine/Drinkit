console.log("ouiui");
var motsClefs = [];
$(document).ready(function () {
    $.ajax({
        //On indique le fichier ou aller consulter
        url: "http://localhost/Fac/drinkit/index.php/ListeTout",
        //Le type de l'envoi (POST ou GET)
        type: "GET",
        //On indique que le résultat sera un tableau JSON
        dataType: "JSON",
        success: function (data) {

            for (let i = 0; i < data.length; i++) {
                motsClefs[i] = data[i].title;
                if (motsClefs[i].length > 50) {
                    motsClefs[i] = motsClefs[i].substring(0, 45) + " ...";
                }
            }
            console.log(motsClefs);
        }
    });
});
window.onload = function () {

    var form = document.getElementById("auto-suggest");
    var input = form.search;

    var list = document.createElement("ul");
    list.className = "suggestions";
    list.style.display = "none";

    form.appendChild(list);

    //lorsque que l'on appuie sur une touche
    input.onkeyup = function () {
        var txt = this.value; //valeur du formulaire
        if (!txt) {
            list.style.display = "none";
            return;
        }

        var suggestions = 0;
        var frag = document.createDocumentFragment();

        //on regarde l'ensemble des mots du tableau
        for (var i = 0, c = motsClefs.length; i < c; i++) {
            //on regarge si le mot courant correspond a txt
            if (new RegExp("^" + txt, "i").test(motsClefs[i])) {
                var word = document.createElement("li"); //création de li
                frag.appendChild(word);
                word.innerHTML = motsClefs[i].replace(new RegExp("^(" + txt + ")", "i"), "<strong>$1</strong>");
                word.mot = motsClefs[i];
                word.onmousedown = function () {
                    input.focus();
                    input.value = this.mot;
                    list.style.display = "none";
                    return false;
                };
                suggestions++;
            }
        }

        if (suggestions) {
            list.innerHTML = "";
            list.appendChild(frag);
            list.style.display = "block";
        } else {
            list.style.display = "none";
        }
    };

    input.onblur = function () {
        list.style.display = "none";
        if (this.value == "")
            this.value = "Rechercher...";
    };
};