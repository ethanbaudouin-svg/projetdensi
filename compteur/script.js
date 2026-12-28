const formulaireRevenus = document.getElementById("formulaire-revenus");
const champStreams = document.getElementById("nombre-streams");
const champRevenu = document.getElementById("revenu-estime");

  formulaireRevenus.addEventListener("submit", (event) => {
    event.preventDefault(); // empêche le rechargement de la page

    // Retire les espaces : « 1 000 000 » est accepté
    const saisie = champStreams.value.replace(/\s/g, "");

    if (!/^\d+$/.test(saisie)) {
      champRevenu.value = "Nombre non valide";
      return;
    }

    const nombreStreams = Number(saisie);
    const revenuEstime = nombreStreams * 0.004;

    champRevenu.value = revenuEstime.toLocaleString("fr-FR", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    }) + " €";
  });