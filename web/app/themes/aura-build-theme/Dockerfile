# Node.js build environment for Vite theme
FROM node:20-alpine

# Install dependencies
RUN apk add --no-cache \
    bash \
    git

# Set working directory
WORKDIR /app

# Copy package files
COPY package*.json ./

# Install node modules with legacy peer deps to handle dependency conflicts
RUN npm install --legacy-peer-deps

# Copy theme files
COPY . .

# Expose Vite dev server port
EXPOSE 5173

# Start Vite dev server
CMD ["npm", "run", "dev", "--", "--host", "0.0.0.0"]
