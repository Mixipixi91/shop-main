window.addEventListener("DOMContentLoaded", async () => {
  const root = document.getElementById("recommendation-root");
  const productId = root.dataset.docid;
  const apiUrl = root.dataset.apiUrl;

  const docid = "puz8P5cBjv4AvNg2AJE1";

  try {
    const response = await fetch(apiUrl + docid, {
      method: "GET",
      headers: { "Content-Type": "application/json" },
    });
    
    const data = await response.json();
    console.log("API URL:", data);

    if (!data || data.length === 0) {
      root.innerHTML = "<p>No recommendations found.</p>";
      return;
    }

    root.innerHTML = "<h3>Recommended products:</h3><ul>" +
      data.map(item =>
        `<li>
          <strong>${item.title}</strong><br>
          Pris: ${item.price} kr<br>
          <img src="${item.imageURL}" alt="${item.title}" style="max-width:100px;"><br>
          ${item.description ? `<p>${item.description}</p>` : ""}
        </li>`).join("") +
      "</ul>";

  } catch (err) {
    console.error(err);
    root.innerHTML = "<p>No recommendations found.</p>";
  }
});