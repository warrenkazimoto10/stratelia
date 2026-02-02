# Script PowerShell pour publier l'API sur GitHub
# Exécutez ce script dans PowerShell en tant qu'administrateur

Write-Host "🚀 Publication de l'API PHP Pure sur GitHub" -ForegroundColor Green
Write-Host "===============================================" -ForegroundColor Green

# Vérifier si Git est installé
try {
    $gitVersion = git --version
    Write-Host "✅ Git détecté: $gitVersion" -ForegroundColor Green
} catch {
    Write-Host "❌ Git n'est pas installé. Veuillez installer Git d'abord." -ForegroundColor Red
    exit 1
}

# Demander l'URL du repository GitHub
$githubUrl = Read-Host "Entrez l'URL de votre repository GitHub (ex: https://github.com/username/stratelia-api-php-pure.git)"

if (-not $githubUrl) {
    Write-Host "❌ URL du repository requise" -ForegroundColor Red
    exit 1
}

# Vérifier si c'est un repository Git
if (-not (Test-Path ".git")) {
    Write-Host "📁 Initialisation du repository Git..." -ForegroundColor Yellow
    git init
} else {
    Write-Host "✅ Repository Git déjà initialisé" -ForegroundColor Green
}

# Ajouter tous les fichiers
Write-Host "📝 Ajout des fichiers..." -ForegroundColor Yellow
git add .

# Vérifier le statut
Write-Host "📊 Statut des fichiers:" -ForegroundColor Yellow
git status

# Demander confirmation
$confirm = Read-Host "Voulez-vous continuer avec le commit ? (y/N)"
if ($confirm -ne "y" -and $confirm -ne "Y") {
    Write-Host "❌ Publication annulée" -ForegroundColor Red
    exit 0
}

# Commit
Write-Host "💾 Création du commit..." -ForegroundColor Yellow
git commit -m "feat: API PHP Pure complète avec hiérarchie des sous-actions

- Endpoint pour liste paginée des sous-actions
- Endpoint pour hiérarchie complète par code/ID  
- Configuration de base de données sécurisée
- Interface de test HTML
- Documentation complète
- Support CORS
- Gestion d'erreurs robuste"

# Ajouter le remote
Write-Host "🔗 Configuration du remote GitHub..." -ForegroundColor Yellow
git remote add origin $githubUrl 2>$null
if ($LASTEXITCODE -ne 0) {
    Write-Host "⚠️  Remote déjà configuré, mise à jour..." -ForegroundColor Yellow
    git remote set-url origin $githubUrl
}

# Pousser vers GitHub
Write-Host "🚀 Publication sur GitHub..." -ForegroundColor Yellow
git branch -M main
git push -u origin main

if ($LASTEXITCODE -eq 0) {
    Write-Host "✅ Publication réussie !" -ForegroundColor Green
    Write-Host "🌐 Votre API est disponible sur: $githubUrl" -ForegroundColor Cyan
    
    # Créer un tag
    $createTag = Read-Host "Voulez-vous créer un tag v1.0.0 ? (y/N)"
    if ($createTag -eq "y" -or $createTag -eq "Y") {
        git tag -a v1.0.0 -m "Version 1.0.0 - API PHP Pure initiale"
        git push origin v1.0.0
        Write-Host "🏷️  Tag v1.0.0 créé et publié" -ForegroundColor Green
    }
    
    Write-Host ""
    Write-Host "🎉 Félicitations ! Votre API est maintenant sur GitHub" -ForegroundColor Green
    Write-Host "📚 N'oubliez pas de:" -ForegroundColor Yellow
    Write-Host "   - Configurer les paramètres de base de données" -ForegroundColor White
    Write-Host "   - Tester l'API avec test_api_php_pure.html" -ForegroundColor White
    Write-Host "   - Ajouter des exemples d'utilisation" -ForegroundColor White
    Write-Host "   - Configurer GitHub Pages si nécessaire" -ForegroundColor White
    
} else {
    Write-Host "❌ Erreur lors de la publication" -ForegroundColor Red
    Write-Host "Vérifiez que:" -ForegroundColor Yellow
    Write-Host "   - L'URL du repository est correcte" -ForegroundColor White
    Write-Host "   - Vous avez les droits d'écriture" -ForegroundColor White
    Write-Host "   - Votre connexion internet fonctionne" -ForegroundColor White
}

Write-Host ""
Write-Host "Appuyez sur une touche pour continuer..."
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
