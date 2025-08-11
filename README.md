# Smart Proximity Detection System

A logistics dashboard that checks if delivery locations are within range of warehouses using Flask API and Laravel frontend.

## What I Built

This is a web application for warehouse delivery validation. It calculates the distance between a warehouse and delivery location, then tells you if the delivery is within the service area.

### Frontend (Laravel)
- Clean dashboard interface
- Form to input delivery coordinates 
- Interactive map where you can click to set delivery points
- Results page showing distance and approval status
- History page tracking all proximity checks
- Responsive design that works on mobile

### Backend (Flask API)  
- Microservice that calculates distances using geospatial formulas
- Takes warehouse and delivery coordinates as input
- Returns distance in meters and whether it's within range
- Uses GeoPy library with Haversine formula for accuracy

## Features

- **Distance Calculation** - Precise distance measurement between two GPS coordinates
- **Proximity Alerts** - Shows if delivery is approved or needs extended service
- **Interactive Map** - Click anywhere to set delivery coordinates
- **Multiple Radius Options** - 100m, 250m, 500m service areas
- **Real-time Results** - Instant validation when you submit coordinates
- **Delivery History** - Tracks all checks with timestamps and results
- **Visual Status** - Green for approved deliveries, red for out of range

## Tech Stack

**Backend:**
- Flask (Python) - API microservice
- GeoPy - Distance calculations
- Flask-CORS - API access from frontend

**Frontend:**
- Laravel (PHP) - Main web application  
- Blade templates - UI views
- HTTP Client - Consumes Flask API
- Leaflet.js - Interactive maps
- OpenStreetMap - Map data

**Deployment:**
- Render/Heroku - Flask API hosting
- Standard web hosting - Laravel app

## How It Works

1. Enter delivery coordinates manually or click on the map
2. Choose service radius (100m to 500m)
3. Click "Analyze Proximity" 
4. Flask API calculates exact distance using coordinates
5. Returns result showing distance and approval status
6. Laravel displays results with visual indicators
7. All checks are saved to history

## API Example

```bash
curl -X POST http://your-flask-api.com/check_proximity \
  -H "Content-Type: application/json" \
  -d '{
    "warehouse": [14.5995, 120.9842], 
    "delivery": [14.6000, 120.9850],
    "radius": 250
  }'
```

Response:
```json
{
  "distance": 426.7,
  "within_range": true
}
```

## About

The app has a modern dark theme with:
- Main dashboard with proximity detection form
- Interactive map showing warehouse and delivery points  
- Results page with approval status and distance
- Service area visualization
- Analytics showing success rates and delivery history

## Setup

1. **Flask API:**
```bash
pip install flask flask-cors geopy
python app.py
```

2. **Laravel Frontend:**
```bash
composer install
php artisan serve
```

3. Update Laravel to point to your Flask API URL

Built this during a web development internship to learn microservice architecture and geospatial calculations.
