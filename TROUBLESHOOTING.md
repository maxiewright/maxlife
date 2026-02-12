# Troubleshooting Guide - MaxLife Application

## Common Issues and Solutions

### Application Issues

#### 500 Internal Server Error

**Symptoms**: Application returns 500 error on all pages

**Solutions**:
1. Check application logs: `storage/logs/laravel.log`
2. Verify `.env` file exists and is configured correctly
3. Clear caches:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   php artisan view:clear
   php artisan route:clear
   ```
4. Check file permissions:
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```
5. Verify APP_DEBUG is set correctly (false in production)

#### Database Connection Errors

**Symptoms**: "SQLSTATE[HY000] [2002] Connection refused" or similar

**Solutions**:
1. Verify database credentials in `.env`
2. Check database server is running
3. Verify network connectivity to database host
4. Check database user has proper permissions
5. Verify database exists:
   ```bash
   php artisan db:show
   ```

#### Queue Not Processing

**Symptoms**: Jobs stuck in queue, not executing

**Solutions**:
1. Check queue worker is running:
   ```bash
   supervisorctl status maxlife-worker
   ```
2. Restart queue workers:
   ```bash
   supervisorctl restart maxlife-worker:*
   ```
3. Check queue logs: `storage/logs/worker.log`
4. Verify Redis/database connection for queue
5. Clear failed jobs:
   ```bash
   php artisan queue:flush
   ```

#### Cache Issues

**Symptoms**: Stale data, configuration not updating

**Solutions**:
1. Clear all caches:
   ```bash
   php artisan optimize:clear
   ```
2. Rebuild caches:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
3. Verify cache driver is working:
   ```bash
   php artisan tinker
   Cache::put('test', 'value', 60);
   Cache::get('test');
   ```

### Performance Issues

#### Slow Page Loads

**Solutions**:
1. Enable OPcache in PHP
2. Use Redis for caching
3. Optimize database queries (check for N+1)
4. Enable query caching
5. Use CDN for static assets
6. Enable HTTP/2
7. Optimize images

#### High Memory Usage

**Solutions**:
1. Increase PHP memory limit in `php.ini`
2. Optimize database queries
3. Use pagination for large datasets
4. Clear old logs regularly
5. Monitor queue worker memory usage

### Authentication Issues

#### Users Cannot Login

**Solutions**:
1. Check Fortify configuration in `config/fortify.php`
2. Verify email verification is not blocking login
3. Check password reset functionality
4. Verify session driver is working
5. Check browser cookies are enabled

#### Two-Factor Authentication Not Working

**Solutions**:
1. Verify 2FA is enabled in Fortify config
2. Check QR code generation
3. Verify recovery codes are saved
4. Check time synchronization (TOTP requires accurate time)

### AI Coach Issues

#### OpenAI API Errors

**Symptoms**: "Rate limit exceeded" or "API call failed"

**Solutions**:
1. Verify `OPENAI_API_KEY` is set correctly
2. Check API key has sufficient credits
3. Verify rate limiting is configured
4. Check API key permissions
5. Review OpenAI API status

#### AI Responses Not Generating

**Solutions**:
1. Check queue is processing jobs
2. Verify OpenAI service is accessible
3. Check application logs for errors
4. Verify user context is being built correctly

### File Upload Issues

#### Avatar Upload Fails

**Solutions**:
1. Check file size limits in PHP (`upload_max_filesize`, `post_max_size`)
2. Verify storage disk is writable
3. Check file type restrictions
4. Verify storage path exists
5. Check disk space availability

### Database Issues

#### Migration Errors

**Solutions**:
1. Check database user has CREATE/ALTER permissions
2. Verify all previous migrations ran successfully
3. Check for conflicting migrations
4. Review migration files for syntax errors
5. Run migrations in transaction mode for safety

#### Data Integrity Issues

**Solutions**:
1. Check foreign key constraints
2. Verify relationships are properly defined
3. Check for orphaned records
4. Run database integrity checks

### Frontend Issues

#### Assets Not Loading

**Solutions**:
1. Run `npm run build` to rebuild assets
2. Clear browser cache
3. Verify `public/build` directory exists
4. Check Vite manifest file
5. Verify asset URLs in production

#### Inertia.js Errors

**Solutions**:
1. Check Inertia middleware is registered
2. Verify CSRF token is included
3. Check browser console for JavaScript errors
4. Verify Inertia version compatibility
5. Clear application caches

### Email Issues

#### Emails Not Sending

**Solutions**:
1. Verify mail configuration in `.env`
2. Test SMTP connection
3. Check mail logs
4. Verify MAIL_FROM_ADDRESS is valid
5. Check spam folder
6. Test with mail testing service (Mailtrap)

### Scheduled Tasks Not Running

**Solutions**:
1. Verify cron job is set up:
   ```bash
   crontab -l
   ```
2. Check Laravel scheduler logs
3. Verify `schedule:run` command is in crontab
4. Test scheduled commands manually
5. Check server timezone is correct

## Debugging Commands

### Check Application Status

```bash
php artisan about
```

### Test Database Connection

```bash
php artisan db:show
php artisan tinker
DB::connection()->getPdo();
```

### Test Queue Connection

```bash
php artisan queue:work --once
```

### Check Routes

```bash
php artisan route:list
```

### View Configuration

```bash
php artisan config:show database
```

### Check Logs

```bash
tail -f storage/logs/laravel.log
```

## Getting Help

1. Check application logs first
2. Review error messages carefully
3. Search Laravel documentation
4. Check GitHub issues
5. Review production readiness checklist

## Emergency Procedures

### Application Down

1. Check error logs immediately
2. Verify database connectivity
3. Check disk space
4. Verify web server is running
5. Check for recent deployments

### Data Loss

1. Stop all operations immediately
2. Restore from latest backup
3. Verify data integrity
4. Review what caused the issue
5. Implement prevention measures

### Security Breach

1. Change all credentials immediately
2. Review access logs
3. Check for unauthorized changes
4. Notify affected users if necessary
5. Review security measures

