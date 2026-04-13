function sosAlert() {
  const status = document.getElementById("status");
  status.innerText = "Sending SOS...";

  if (!navigator.geolocation) {
    status.innerText = "Geolocation not supported.";
    return;
  }

  navigator.geolocation.getCurrentPosition(
    (position) => {
      const lat = position.coords.latitude;
      const lon = position.coords.longitude;

      const locationLink = `https://www.google.com/maps?q=${lat},${lon}`;
      const message = ` EMERGENCY!\nI need help.\nMy location: ${locationLink}`;

      // Email (works on laptop)
      window.location.href =
        `mailto:help@example.com?subject=SOS Alert&body=${encodeURIComponent(message)}`;

      // WhatsApp Web
      window.open(`https://wa.me/?text=${encodeURIComponent(message)}`);

      status.innerText = "SOS sent!";
    },
    () => {
      status.innerText = "Location access denied.";
    }
  );
}
