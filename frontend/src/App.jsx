import React, { useState } from 'react';
import axios from 'axios';
import './App.css';

function App() {
  const [url, setUrl] = useState('');
  const [shortUrl, setShortUrl] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const [copied, setCopied] = useState(false);

  const API_URL = 'http://localhost:8000/shorten.php';

  const handleSubmit = async (e) => {
    e.preventDefault();
    setError('');
    setShortUrl('');
    setCopied(false);

    // Validate input
    if (!url.trim()) {
      setError('Please enter a URL');
      return;
    }

    // Basic URL validation
    try {
      new URL(url);
    } catch {
      setError('Please enter a valid URL (including http:// or https://)');
      return;
    }

    setLoading(true);

    try {
      const response = await axios.post(API_URL, {
        url: url.trim()
      });

      if (response.data.success) {
        setShortUrl(response.data.short_url);
        setUrl('');
      } else {
        setError(response.data.error || 'Failed to shorten URL');
      }
    } catch (err) {
      if (err.response && err.response.data && err.response.data.error) {
        setError(err.response.data.error);
      } else if (err.message) {
        setError('Connection error: ' + err.message);
      } else {
        setError('Failed to shorten URL. Please try again.');
      }
    } finally {
      setLoading(false);
    }
  };

  const copyToClipboard = () => {
    navigator.clipboard.writeText(shortUrl).then(() => {
      setCopied(true);
      setTimeout(() => setCopied(false), 2000);
    });
  };

  return (
    <div className="container">
      <div className="card">
        <h1 className="title">🔗 URL Shortener</h1>
        <p className="subtitle">Transform long URLs into short, shareable links</p>

        <form onSubmit={handleSubmit} className="form">
          <div className="input-group">
            <input
              type="text"
              value={url}
              onChange={(e) => setUrl(e.target.value)}
              placeholder="Enter your long URL here..."
              className="input"
              disabled={loading}
            />
          </div>

          <button 
            type="submit" 
            className="button"
            disabled={loading}
          >
            {loading ? 'Shortening...' : 'Shorten URL'}
          </button>
        </form>

        {error && (
          <div className="error">
            <span>⚠️</span> {error}
          </div>
        )}

        {shortUrl && (
          <div className="result">
            <h3 className="result-title">Your shortened URL:</h3>
            <div className="result-box">
              <a 
                href={shortUrl} 
                target="_blank" 
                rel="noopener noreferrer"
                className="short-url"
              >
                {shortUrl}
              </a>
              <button 
                onClick={copyToClipboard}
                className="copy-button"
                title="Copy to clipboard"
              >
                {copied ? '✓ Copied!' : '📋 Copy'}
              </button>
            </div>
          </div>
        )}

        <div className="info">
          <p>💡 <strong>Tip:</strong> Include http:// or https:// in your URL</p>
        </div>
      </div>
    </div>
  );
}

export default App;
