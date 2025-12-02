#!/bin/bash

set -euo pipefail

script_dir=$(cd "$(dirname "$0")" && pwd)
project_dir=$(dirname "$script_dir")
env_file="$project_dir/.env"

if [ ! -f "$env_file" ]; then
    echo "Error: .env file not found at $env_file"
    exit 1
fi

# 加载环境变量
. "$env_file"

# 检查必要的环境变量
if [ -z "$MYSQL_ROOT_PASSWORD" ] || [ -z "$MYSQL_DATABASE" ]; then
    echo "Error: MYSQL_ROOT_PASSWORD or MYSQL_DATABASE not set in .env file"
    exit 1
fi

# 创建备份目录
backup_dir="$project_dir/.backups"
mkdir -p "$backup_dir"

# 生成备份文件名 DB_<数据库名>_<时间戳>.sql
timestamp=$(date +%Y%m%d_%H%M%S)
sql_file="$backup_dir/DB_${MYSQL_DATABASE}_${timestamp}.sql"
backup_file="$backup_dir/DB_${MYSQL_DATABASE}_${timestamp}.tar.gz"
container_name="ngnl-wiki-blog-db-1"

# 检查容器是否存在
if ! docker ps --format '{{.Names}}' | grep -q "^${container_name}$"; then
    echo "Error: Container ${container_name} not found or not running"
    exit 1
fi

# 执行数据库备份
echo "Backing up database ${MYSQL_DATABASE} from container ${container_name}..."
docker exec -i "${container_name}" mysqldump -u root -p"${MYSQL_ROOT_PASSWORD}" "${MYSQL_DATABASE}" > "$sql_file"

if [ $? -eq 0 ]; then
    echo "Database backup completed successfully: $sql_file"
    # 打包并压缩备份文件为 tar.gz
    echo "Compressing backup file..."
    cd "$backup_dir"
    tar -czf "$backup_file" "$(basename "$sql_file")"
    # 删除临时的 .sql 文件
    rm -f "$sql_file"
    echo "Backup compressed: $backup_file"
    
    # 只保留最新的5个备份文件
    echo "Cleaning up old backups (keeping only the latest 5)..."
    backup_pattern="DB_${MYSQL_DATABASE}_*.tar.gz"
    # 按修改时间倒序排列，跳过最新的5个，删除其余的
    mapfile -t old_backups < <(ls -t $backup_pattern 2>/dev/null | tail -n +6 || true)
    if [ ${#old_backups[@]} -gt 0 ]; then
        for old_backup in "${old_backups[@]}"; do
            if [ -f "$old_backup" ]; then
                echo "Removing old backup: $(basename "$old_backup")"
                rm -f "$old_backup"
            fi
        done
        echo "Old backups cleaned up"
    else
        echo "No old backups to clean up"
    fi
else
    echo "Error: Database backup failed"
    exit 1
fi
