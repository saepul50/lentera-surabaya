module.exports = {
  apps: [
    {
      name: 'lentera-chat',
      script: 'server.js',
      cwd: __dirname,
      env: {
        NODE_ENV: 'production',
        PORT: process.env.PORT || 3000
      }
    },
    {
      name: 'lentera-php',
      // pm2 can run non-node scripts by specifying an interpreter
      script: 'modul-a-php',
      cwd: __dirname + '/../',
      interpreter: 'php',
      args: '-S localhost:8080 -t modul-a-php',
      env: {
        NODE_ENV: 'production'
      }
    }
  ]
};
