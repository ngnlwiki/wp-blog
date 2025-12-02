# No Wiki No Life Blog

https://blog.ngnl.wiki

## 启动与停止

**启动服务**

```bash
docker compose up -d
```

**停止服务**

```bash
docker compose down
```

## 备份数据库

```bash
./scripts/dump_db.sh
./scripts/upload_backups.sh
```
