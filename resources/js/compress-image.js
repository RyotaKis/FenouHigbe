/**
 * Redimensionne et recompresse une image dans le navigateur avant l'envoi.
 * Le passage par un <canvas> supprime aussi les métadonnées EXIF
 * (position GPS, appareil, date…).
 */
export async function compressImage(file, { maxDimension = 2000, quality = 0.8 } = {}) {
    const bitmap = await createImageBitmap(file);

    const scale = Math.min(1, maxDimension / Math.max(bitmap.width, bitmap.height));
    const width = Math.round(bitmap.width * scale);
    const height = Math.round(bitmap.height * scale);

    const canvas = document.createElement('canvas');
    canvas.width = width;
    canvas.height = height;
    const ctx = canvas.getContext('2d');
    if (!ctx) throw new Error('Votre navigateur ne peut pas préparer cette image.');

    ctx.drawImage(bitmap, 0, 0, width, height);
    bitmap.close();

    const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', quality));
    if (!blob) throw new Error('Votre navigateur ne peut pas préparer cette image.');

    return blob;
}
