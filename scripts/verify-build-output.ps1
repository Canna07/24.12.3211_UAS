$buildDir = Join-Path $PSScriptRoot '..\public\build'
if (Test-Path $buildDir) {
    Write-Host "Output directory found: $buildDir"
    Get-ChildItem $buildDir | Select-Object Name,Length
} else {
    Write-Host "Output directory not found: $buildDir"
    exit 1
}
