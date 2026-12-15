@echo off
rem Package WordPress theme into a zip with a kuaieat/ root folder (Windows).
rem Usage: package.bat                  -> dist\kuaieat-<version>.zip
rem        package.bat D:\out.zip       -> custom output path
rem        package.bat -o D:\out.zip    -> custom output path
setlocal
chcp 65001 >nul
set "PKG_SELF=%~f0"
set "PKG_DIR=%~dp0"
set "PKG_OUT=%~1"
if /i "%~1"=="-o" set "PKG_OUT=%~2"
powershell -NoProfile -ExecutionPolicy Bypass -Command "$t=[IO.File]::ReadAllText($env:PKG_SELF,[Text.Encoding]::UTF8); $k='#__PS'+'__'; Invoke-Expression $t.Substring($t.LastIndexOf($k)+$k.Length) | Out-Null"
set "PKG_RC=%errorlevel%"
exit /b %PKG_RC%
#__PS__
$ErrorActionPreference = 'Stop'
[Console]::OutputEncoding = New-Object System.Text.UTF8Encoding($false)

Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$themeDir = (Resolve-Path -LiteralPath $env:PKG_DIR).Path.TrimEnd('\', '/')
$slug = Split-Path -Leaf $themeDir
$stylePath = Join-Path $themeDir 'style.css'
if (-not (Test-Path -LiteralPath $stylePath -PathType Leaf)) {
    Write-Host "错误: $themeDir 下找不到 style.css，请把 package.bat 放在主题根目录" -ForegroundColor Red
    exit 1
}

$styleHead = [IO.File]::ReadAllText($stylePath, [Text.Encoding]::UTF8)
if ($styleHead.Length -gt 8192) { $styleHead = $styleHead.Substring(0, 8192) }
$m = [regex]::Match($styleHead, '(?m)^\s*Version:\s*(\S+)')
if (-not $m.Success) {
    Write-Host '错误: style.css 头部未找到 Version 字段' -ForegroundColor Red
    exit 1
}
$version = $m.Groups[1].Value

$outArg = ''
if ($env:PKG_OUT) { $outArg = $env:PKG_OUT.Trim().Trim('"') }
if ($outArg) {
    if (-not [IO.Path]::IsPathRooted($outArg)) { $outArg = Join-Path (Get-Location).Path $outArg }
    if ([IO.Path]::GetExtension($outArg).ToLowerInvariant() -ne '.zip') { $outArg += '.zip' }
    $out = [IO.Path]::GetFullPath($outArg)
} else {
    $out = Join-Path (Join-Path $themeDir 'dist') "$slug-$version.zip"
}

$excludeDirs = @('.git', '.svn', '.hg', '.workbuddy', '.idea', '.vscode', 'node_modules', 'vendor', 'dist', '__pycache__')
$excludeNames = @('.DS_Store', 'Thumbs.db', 'Desktop.ini', '.gitignore', '.gitattributes', '.gitmodules', '.env', 'package.bat', 'package.sh')
$excludePattern = '\.(zip|log|bak|tmp|swp|swo)$|~$|^\.env\.'

$files = New-Object 'System.Collections.Generic.List[System.IO.FileInfo]'
$stack = New-Object 'System.Collections.Generic.Stack[System.IO.DirectoryInfo]'
$stack.Push((New-Object System.IO.DirectoryInfo($themeDir)))
while ($stack.Count -gt 0) {
    $dir = $stack.Pop()
    foreach ($f in $dir.GetFiles()) {
        if ($excludeNames -contains $f.Name) { continue }
        if ($f.Name -match $excludePattern) { continue }
        if ([string]::Equals($f.FullName, $out, [StringComparison]::OrdinalIgnoreCase)) { continue }
        $files.Add($f)
    }
    foreach ($d in $dir.GetDirectories()) {
        if ($excludeDirs -contains $d.Name) { continue }
        $stack.Push($d)
    }
}

$items = @($files | ForEach-Object {
    $rel = $_.FullName.Substring($themeDir.Length + 1).Replace('\', '/')
    [pscustomobject]@{ Full = $_.FullName; Rel = $rel }
} | Sort-Object Rel)

if (-not ($items | Where-Object { $_.Rel -eq 'index.php' })) {
    Write-Host '提示: 主题根目录缺少 index.php，部分 WordPress 环境会拒绝安装' -ForegroundColor Yellow
}

$outDir = Split-Path -Parent $out
if ($outDir -and -not (Test-Path -LiteralPath $outDir)) { [void][IO.Directory]::CreateDirectory($outDir) }
$tmp = "$out.tmp"
if (Test-Path -LiteralPath $tmp) { Remove-Item -LiteralPath $tmp -Force }

$fs = [IO.File]::Open($tmp, [IO.FileMode]::Create, [IO.FileAccess]::ReadWrite)
try {
    $zip = New-Object System.IO.Compression.ZipArchive($fs, [System.IO.Compression.ZipArchiveMode]::Create)
    try {
        foreach ($item in $items) {
            $entryName = "$slug/$($item.Rel)"
            [void][System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $item.Full, $entryName, [System.IO.Compression.CompressionLevel]::Optimal)
        }
    } finally {
        $zip.Dispose()
    }
} finally {
    $fs.Dispose()
}

try {
    $verify = [System.IO.Compression.ZipFile]::OpenRead($tmp)
    try { $names = @($verify.Entries | ForEach-Object { $_.FullName }) } finally { $verify.Dispose() }
    $bad = @($names | Where-Object { $_ -notlike "$slug/*" -or $_.Contains('\') })
    if ($bad.Count -gt 0 -or ($names -notcontains "$slug/style.css")) {
        throw '压缩包内存在不在主题根目录下的条目，或缺少 style.css'
    }
    Move-Item -LiteralPath $tmp -Destination $out -Force
} catch {
    Remove-Item -LiteralPath $tmp -Force -ErrorAction SilentlyContinue
    throw
}

$sizeKb = [math]::Round((Get-Item -LiteralPath $out).Length / 1KB, 1)
Write-Host "打包完成: $out"
Write-Host "主题目录: $slug/  版本: $version"
Write-Host "文件数量: $($names.Count)"
Write-Host "压缩包大小: $sizeKb KB"
