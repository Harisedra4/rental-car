#!/usr/bin/env node

/**
 * Script pour télécharger une page HTML en PDF depuis une URL
 *
 * Usage:
 *   node scripts/html-to-pdf.js <url> [output-path]
 *
 * Exemples:
 *   node scripts/html-to-pdf.js https://example.com
 *   node scripts/html-to-pdf.js https://example.com output/mon-fichier.pdf
 *   node scripts/html-to-pdf.js http://localhost:8000/admin/booking/123/invoice var/invoices/invoice-123.pdf
 */

const puppeteer = require('puppeteer');
const path = require('path');
const fs = require('fs');

// Configuration par défaut
const DEFAULT_OUTPUT_DIR = 'var/pdf-downloads';
const DEFAULT_FILENAME = 'download.pdf';

/**
 * Télécharge une page HTML en PDF
 */
async function downloadHtmlToPdf(url, outputPath = null) {
    // Générer le chemin de sortie par défaut si non fourni
    if (!outputPath) {
        const timestamp = new Date().toISOString().replace(/[:.]/g, '-');
        outputPath = path.join(DEFAULT_OUTPUT_DIR, `page-${timestamp}.pdf`);
    }

    // Résoudre le chemin absolu
    const absolutePath = path.resolve(outputPath);
    const outputDir = path.dirname(absolutePath);

    // Créer le répertoire de sortie s'il n'existe pas
    if (!fs.existsSync(outputDir)) {
        fs.mkdirSync(outputDir, { recursive: true });
        console.log(`✓ Répertoire créé: ${outputDir}`);
    }

    console.log(`\n🌐 URL: ${url}`);
    console.log(`📄 Fichier de sortie: ${absolutePath}\n`);

    let browser;
    try {
        // Lancer le navigateur
        console.log('🚀 Lancement du navigateur...');
        browser = await puppeteer.launch({
            headless: 'new',
            args: [
                '--no-sandbox',
                '--disable-setuid-sandbox',
                '--disable-dev-shm-usage',
                '--disable-software-rasterizer',
                '--disable-extensions',
                '--disable-dev-shm-usage',
                '--disable-accelerated-2d-canvas',
                '--no-first-run',
                '--no-zygote',
                '--single-process',
                '--disable-gpu'
            ],
            executablePath: '/home/idrive/.cache/puppeteer/chrome/linux-141.0.7390.78/chrome-linux64/chrome'
        });

        // Créer une nouvelle page
        const page = await browser.newPage();

        // Configuration du viewport (optionnel)
        await page.setViewport({
            width: 1200,
            height: 800
        });

        // Naviguer vers l'URL
        console.log('🔄 Chargement de la page...');
        await page.goto(url, {
            waitUntil: 'networkidle2', // Attendre que la page soit complètement chargée
            timeout: 60000 // Timeout de 60 secondes
        });

        console.log('✓ Page chargée');

        // Générer le PDF
        console.log('📝 Génération du PDF...');
        await page.pdf({
            path: absolutePath,
            format: 'A3',
            printBackground: true,
            margin: {
                top: '20px',
                right: '20px',
                bottom: '20px',
                left: '20px'
            }
        });

        console.log(`\n✅ PDF généré avec succès: ${absolutePath}`);

        // Afficher la taille du fichier
        const stats = fs.statSync(absolutePath);
        const fileSizeInBytes = stats.size;
        const fileSizeInKB = (fileSizeInBytes / 1024).toFixed(2);
        console.log(`📊 Taille: ${fileSizeInKB} KB\n`);

        return absolutePath;

    } catch (error) {
        console.error('\n❌ Erreur lors de la génération du PDF:');
        console.error(error.message);
        throw error;
    } finally {
        // Fermer le navigateur
        if (browser) {
            await browser.close();
            console.log('🔒 Navigateur fermé');
        }
    }
}

/**
 * Afficher l'aide
 */
function showHelp() {
    console.log(`
Usage: node scripts/html-to-pdf.js <url> [output-path]

Arguments:
  url           URL de la page HTML à convertir en PDF (requis)
  output-path   Chemin du fichier PDF de sortie (optionnel)
                Par défaut: ${DEFAULT_OUTPUT_DIR}/page-<timestamp>.pdf

Exemples:
  # Générer un PDF avec un nom automatique
  node scripts/html-to-pdf.js https://example.com

  # Spécifier le chemin de sortie
  node scripts/html-to-pdf.js https://example.com output/mon-fichier.pdf

  # Générer une facture locale
  node scripts/html-to-pdf.js http://localhost:8000/admin/booking/123/invoice var/invoices/invoice-123.pdf

Options PDF:
  - Format: A4
  - Marges: 20px de chaque côté
  - Arrière-plans imprimés: Oui
  - Timeout: 60 secondes
    `);
}

// Point d'entrée du script
if (require.main === module) {
    const args = process.argv.slice(2);

    // Vérifier les arguments
    if (args.length === 0 || args[0] === '--help' || args[0] === '-h') {
        showHelp();
        process.exit(0);
    }

    const url = args[0];
    const outputPath = args[1] || null;

    // Valider l'URL
    try {
        new URL(url);
    } catch (error) {
        console.error(`\n❌ URL invalide: ${url}\n`);
        showHelp();
        process.exit(1);
    }

    // Exécuter la conversion
    downloadHtmlToPdf(url, outputPath)
        .then(() => {
            process.exit(0);
        })
        .catch((error) => {
            console.error(error);
            process.exit(1);
        });
}

// Exporter pour utilisation comme module
module.exports = { downloadHtmlToPdf };