# Project Agent Instructions

## Gemini API CLI (`gemini-api`)

`gemini-api` (`v0.5.0`) is installed at `C:\Users\Administrator\AppData\Local\Programs\gemini-api\gemini-api.exe`.

- **Authentication:** Requires `GEMINI_API_KEY` (from Google AI Studio) set in the environment or via `gemini-api configure` (stored in `C:\Users\Administrator\.config\gemini-api\config.yaml`). Never print or log API keys.
- **Verify setup:**
  - `gemini-api whoami`
  - `gemini-api models`
- **Dry-run before live calls:**
  - `gemini-api generate "<prompt>" --dry-run`
  - `gemini-api image "<prompt>" --dry-run`
- **Common commands:**
  - Text / multimodal: `gemini-api generate "<prompt>"`
  - Image: `gemini-api image "<prompt>"`
  - Speech / TTS: `gemini-api tts "<text>"`
  - Music: `gemini-api music "<prompt>"`
  - Video: `gemini-api video "<prompt>"`
  - Analysis / transcription: `gemini-api analyze`, `gemini-api transcribe`
