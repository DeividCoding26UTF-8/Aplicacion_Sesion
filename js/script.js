function mostrar(id){

    let paneles=
    document.querySelectorAll(".panel");

    paneles.forEach(panel=>{

        panel.style.display="none";

    });

    document.getElementById(id)
    .style.display="block";
}