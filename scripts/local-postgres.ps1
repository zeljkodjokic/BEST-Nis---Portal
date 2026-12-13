param(
    [ValidateSet('Start', 'Stop')]
    [string]$Action = 'Start'
)
$ErrorActionPreference = 'Stop'
$projectRoot = Split-Path -Parent $PSScriptRoot
$localRoot = Join-Path $projectRoot 'backend/.local'
$version = '18.7.0'
$toolsRoot = Join-Path $localRoot "postgres-tools/$version"
$pgCtl = Join-Path $toolsRoot 'bin/pg_ctl.exe'
$dataRoot = Join-Path $localRoot 'postgres-data-18'
$logFile = Join-Path $localRoot 'postgres.log'

if ($Action -eq 'Stop') {
    if (!(Test-Path -LiteralPath $pgCtl)) { throw 'Local PostgreSQL tools are missing.' }
    & $pgCtl -D $dataRoot -m fast -w stop
    if ($LASTEXITCODE -ne 0) { throw 'Local PostgreSQL did not stop.' }
    exit 0
}

if (!$env:PORTAL_LOCAL_DB_PASSWORD -or $env:PORTAL_LOCAL_DB_PASSWORD.Length -lt 16) {
    throw 'Set PORTAL_LOCAL_DB_PASSWORD to a local development password of at least 16 characters.'
}
if (!(Test-Path -LiteralPath $pgCtl)) {
    New-Item -ItemType Directory -Force -Path $toolsRoot | Out-Null
    $url = "https://repo.maven.apache.org/maven2/io/zonky/test/postgres/embedded-postgres-binaries-windows-amd64/$version/embedded-postgres-binaries-windows-amd64-$version.jar"
    $archive = Join-Path $toolsRoot 'postgres.jar'
    Invoke-WebRequest -Uri $url -OutFile $archive
    $expected = (Invoke-RestMethod -Uri "$url.sha256").Trim()
    if ((Get-FileHash -LiteralPath $archive -Algorithm SHA256).Hash -ne $expected) {
        throw 'PostgreSQL test archive checksum mismatch.'
    }
    & tar.exe -xf $archive -C $toolsRoot postgres-windows-x86_64.txz
    if ($LASTEXITCODE -ne 0) { throw 'Could not unpack PostgreSQL bundle.' }
    & tar.exe -xf (Join-Path $toolsRoot 'postgres-windows-x86_64.txz') -C $toolsRoot
    if ($LASTEXITCODE -ne 0) { throw 'Could not unpack PostgreSQL tools.' }
}
if (!(Test-Path -LiteralPath (Join-Path $dataRoot 'PG_VERSION'))) {
    $passwordFile = Join-Path $localRoot 'postgres-init-password'
    try {
        [IO.File]::WriteAllText($passwordFile, $env:PORTAL_LOCAL_DB_PASSWORD)
        & (Join-Path $toolsRoot 'bin/initdb.exe') -D $dataRoot -U portal_local --encoding=UTF8 --locale=C --auth-host=scram-sha-256 --auth-local=scram-sha-256 "--pwfile=$passwordFile"
        if ($LASTEXITCODE -ne 0) { throw 'Could not initialize local PostgreSQL.' }
    } finally {
        if (Test-Path -LiteralPath $passwordFile) { Remove-Item -LiteralPath $passwordFile }
    }
}
& $pgCtl -D $dataRoot status | Out-Null
if ($LASTEXITCODE -ne 0) {
    & $pgCtl -D $dataRoot -l $logFile -o '-h 127.0.0.1 -p 55432 -c timezone=UTC' -w start
    if ($LASTEXITCODE -ne 0) { throw 'Could not start local PostgreSQL.' }
}
Write-Output 'Development PostgreSQL is listening on 127.0.0.1:55432.'
Write-Output 'Run LocalDatabaseSetup.java once using the PostgreSQL JDBC driver to create portal_dev and portal_test.'
