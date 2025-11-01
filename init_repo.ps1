# Script PowerShell to prepare the git repo and initial commit
Param()

Write-Host "This script will initialize a git repository, create initial commit and remind you to set remote."
Write-Host "It will NOT push to any remote."

if (-not (Test-Path -Path .git)) {
    git init
    git add .
    git commit -m "Initial commit - prepare repo for deployment"
    Write-Host "Repository initialized and initial commit created."
} else {
    Write-Host ".git already exists. Skipping init."
}

Write-Host "Next steps (example):"
Write-Host "  git remote add origin https://github.com/<your-user>/kaysolou_shop.git"
Write-Host "  git branch -M main"
Write-Host "  git push -u origin main"

Write-Host "Remember: do NOT commit config.php or mail_settings.php (they are in .gitignore)."
