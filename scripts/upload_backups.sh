#!/bin/bash

script_dir=$(cd "$(dirname "$0")" && pwd)
project_dir=$(dirname "$script_dir")
backup_dir="$project_dir/.backups"

if [ ! -d "$backup_dir" ]; then
    echo "Error: Backup directory not found at $backup_dir"
    exit 1
fi

rclone sync "$backup_dir" r2:cloud-epb/backups/ngnlwiki_blog --progress
