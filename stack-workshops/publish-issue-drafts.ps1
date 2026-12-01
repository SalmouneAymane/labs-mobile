[CmdletBinding(SupportsShouldProcess = $true)]
param(
    [string]$DraftDirectory = (Join-Path $PSScriptRoot 'issue-drafts'),
    [string]$Repository = 'SalmouneAymane/labs-mobile',
    [string]$ProjectOwner = 'SalmouneAymane',
    [int]$ProjectNumber = 5
)

$ErrorActionPreference = 'Stop'

if (-not (Get-Command gh -ErrorAction SilentlyContinue)) {
    throw 'GitHub CLI (gh) is required. Install it and authenticate before publishing.'
}

$gitDirectory = & git -C $PSScriptRoot rev-parse --absolute-git-dir
if ($LASTEXITCODE -ne 0 -or [string]::IsNullOrWhiteSpace(($gitDirectory | Select-Object -First 1))) {
    throw 'Could not locate the repository .git directory.'
}
$gitDirectory = ($gitDirectory | Select-Object -First 1).Trim()
$statePath = Join-Path $gitDirectory 'stack-workshops-issue-publish-state.json'
$state = @{}

if (Test-Path -LiteralPath $statePath) {
    $stateContent = Get-Content -LiteralPath $statePath -Raw
    if (-not [string]::IsNullOrWhiteSpace($stateContent)) {
        $savedState = ConvertFrom-Json -InputObject $stateContent
        foreach ($property in $savedState.PSObject.Properties) {
            $state[$property.Name] = [pscustomobject]@{
                issueUrl = [string]$property.Value.issueUrl
                projectAdded = [bool]$property.Value.projectAdded
            }
        }
    }
}

$drafts = @(Get-ChildItem -LiteralPath $DraftDirectory -Filter '*.issue.md' -File | Sort-Object Name)
if ($drafts.Count -eq 0) {
    Write-Output "No user-authored *.issue.md drafts found in $DraftDirectory."
    exit 0
}

foreach ($draft in $drafts) {
    $issueUrl = $null
    $title = $null
    $body = $null

    if ($state.ContainsKey($draft.Name)) {
        $record = $state[$draft.Name]
        $issueUrl = $record.issueUrl
        if ([string]::IsNullOrWhiteSpace($issueUrl)) {
            throw "State for '$($draft.Name)' has no issue URL. Review $statePath before continuing."
        }
        if ($record.projectAdded) {
            Write-Output "Already published: $issueUrl"
            continue
        }
    }
    else {
        $draftContent = Get-Content -LiteralPath $draft.FullName -Raw
        $frontMatterMatch = [regex]::Match(
            $draftContent,
            '\A---\r?\n(?<metadata>.*?)\r?\n---\r?\n(?<body>[\s\S]*)\z'
        )
        if (-not $frontMatterMatch.Success) {
            throw "'$($draft.Name)' must start with YAML front matter containing a title."
        }

        $titleMatch = [regex]::Match($frontMatterMatch.Groups['metadata'].Value, '(?m)^title:\s*(?<value>.+?)\s*$')
        if (-not $titleMatch.Success) {
            throw "'$($draft.Name)' is missing a title in its YAML front matter."
        }

        $title = $titleMatch.Groups['value'].Value.Trim()
        if ($title.Length -ge 2 -and
            (($title.StartsWith('"') -and $title.EndsWith('"')) -or
                ($title.StartsWith("'") -and $title.EndsWith("'")))) {
            $title = $title.Substring(1, $title.Length - 2)
        }
        $body = $frontMatterMatch.Groups['body'].Value
        if ([string]::IsNullOrWhiteSpace($title) -or [string]::IsNullOrWhiteSpace($body)) {
            throw "'$($draft.Name)' must contain a non-empty title and issue body written by you."
        }
    }

    if (-not $PSCmdlet.ShouldProcess($draft.Name, "Publish issue to $Repository and add it to project $ProjectNumber")) {
        continue
    }

    if (-not $issueUrl) {
        $temporaryBody = Join-Path ([System.IO.Path]::GetTempPath()) ("issue-draft-" + [guid]::NewGuid().ToString('N') + '.md')
        try {
            [System.IO.File]::WriteAllText($temporaryBody, $body, [System.Text.UTF8Encoding]::new($false))
            $createOutput = & gh issue create --repo $Repository --title $title --body-file $temporaryBody
            if ($LASTEXITCODE -ne 0) {
                throw "GitHub CLI could not create the issue for '$($draft.Name)'."
            }
            $issueUrl = ($createOutput | Select-Object -Last 1).ToString().Trim()
            if ($issueUrl -notmatch '^https://github\.com/.+/.+/issues/\d+$') {
                throw "GitHub CLI returned an unexpected issue URL for '$($draft.Name)': $issueUrl"
            }
        }
        finally {
            if (Test-Path -LiteralPath $temporaryBody) {
                Remove-Item -LiteralPath $temporaryBody -Force
            }
        }

        $state[$draft.Name] = [pscustomobject]@{
            issueUrl = $issueUrl
            projectAdded = $false
        }
        ConvertTo-Json -InputObject $state -Depth 4 |
            Set-Content -LiteralPath $statePath -Encoding UTF8
    }

    $addOutput = & gh project item-add $ProjectNumber --owner $ProjectOwner --url $issueUrl
    if ($LASTEXITCODE -ne 0) {
        throw "Issue created at $issueUrl, but adding it to project $ProjectNumber failed. Rerun the script to retry the board step."
    }

    $state[$draft.Name] = [pscustomobject]@{
        issueUrl = $issueUrl
        projectAdded = $true
    }
    ConvertTo-Json -InputObject $state -Depth 4 |
        Set-Content -LiteralPath $statePath -Encoding UTF8

    Write-Output "Published and added to project: $issueUrl"
}
