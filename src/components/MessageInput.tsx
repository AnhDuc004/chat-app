import { useState, useRef } from "react";
import { Send, Paperclip, Smile, Mic, Video, Image, FileText } from "lucide-react";
import { Button } from "@/components/ui/button";
import { Textarea } from "@/components/ui/textarea";
import { Popover, PopoverContent, PopoverTrigger } from "@/components/ui/popover";
import { Tooltip, TooltipContent, TooltipTrigger } from "@/components/ui/tooltip";

interface MessageInputProps {
  onSendMessage: (content: string) => void;
  placeholder?: string;
}

export const MessageInput = ({ onSendMessage, placeholder = "Type a message..." }: MessageInputProps) => {
  const [message, setMessage] = useState("");
  const [isRecording, setIsRecording] = useState(false);
  const fileInputRef = useRef<HTMLInputElement>(null);
  const imageInputRef = useRef<HTMLInputElement>(null);
  const textareaRef = useRef<HTMLTextAreaElement>(null);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (message.trim()) {
      onSendMessage(message.trim());
      setMessage("");
      // Reset textarea height
      if (textareaRef.current) {
        textareaRef.current.style.height = 'auto';
      }
    }
  };

  const handleKeyDown = (e: React.KeyboardEvent) => {
    if (e.key === "Enter" && !e.shiftKey) {
      e.preventDefault();
      handleSubmit(e);
    }
  };

  const handleInputChange = (e: React.ChangeEvent<HTMLTextAreaElement>) => {
    setMessage(e.target.value);

    // Auto-resize textarea
    const textarea = e.target;
    textarea.style.height = 'auto';
    textarea.style.height = Math.min(textarea.scrollHeight, 120) + 'px';
  };

  const handleFileUpload = (type: 'file' | 'image') => {
    const input = type === 'file' ? fileInputRef.current : imageInputRef.current;
    input?.click();
  };

  const handleFileChange = (e: React.ChangeEvent<HTMLInputElement>, type: string) => {
    const file = e.target.files?.[0];
    if (file) {
      console.log(`Uploading ${type}:`, file.name);
      // TODO: Implement file upload
    }
  };

  const handleVoiceRecording = () => {
    setIsRecording(!isRecording);
    console.log(isRecording ? "Stopping recording" : "Starting recording");
    // TODO: Implement voice recording
  };

  const handleVideoCall = () => {
    console.log("Starting video call");
    // TODO: Implement video call
  };

  const emojis = [
    "😀", "😃", "😄", "😁", "😊", "😍", "🥰", "😘",
    "😗", "🤗", "🤔", "😎", "👍", "👎", "❤️", "💯",
    "🎉", "🔥", "💪", "👏", "🙌", "✨", "💖", "😂"
  ];

  const handleEmojiSelect = (emoji: string) => {
    setMessage(prev => prev + emoji);
    // Focus back to textarea
    textareaRef.current?.focus();
  };

  return (
    <div className="bg-white border-t border-gray-200 p-4 shadow-lg">
      <form onSubmit={handleSubmit} className="space-y-3">
        {/* Main input area */}
        <div className="flex items-end gap-3">
          {/* Attachment menu */}
          <Popover>
            <PopoverTrigger asChild>
              <Button variant="ghost" size="icon" className="shrink-0 h-10 w-10">
                <Paperclip className="h-5 w-5" />
              </Button>
            </PopoverTrigger>
            <PopoverContent className="w-52 p-3" side="top" align="start">
              <div className="grid grid-cols-2 gap-2">
                <Button
                  variant="ghost"
                  size="sm"
                  className="flex flex-col gap-2 h-auto p-3 hover:bg-gray-100"
                  onClick={() => handleFileUpload('image')}
                >
                  <Image className="h-5 w-5 text-blue-500" />
                  <span className="text-xs font-medium">Image</span>
                </Button>
                <Button
                  variant="ghost"
                  size="sm"
                  className="flex flex-col gap-2 h-auto p-3 hover:bg-gray-100"
                  onClick={() => handleFileUpload('file')}
                >
                  <FileText className="h-5 w-5 text-green-500" />
                  <span className="text-xs font-medium">File</span>
                </Button>
                <Button
                  variant="ghost"
                  size="sm"
                  className="flex flex-col gap-2 h-auto p-3 hover:bg-gray-100"
                  onClick={handleVideoCall}
                >
                  <Video className="h-5 w-5 text-purple-500" />
                  <span className="text-xs font-medium">Video Call</span>
                </Button>
                <Button
                  variant="ghost"
                  size="sm"
                  className="flex flex-col gap-2 h-auto p-3 hover:bg-gray-100"
                  onClick={handleVoiceRecording}
                >
                  <Mic className="h-5 w-5 text-red-500" />
                  <span className="text-xs font-medium">Voice</span>
                </Button>
              </div>
            </PopoverContent>
          </Popover>

          {/* Text input container */}
          <div className="flex-1 relative">
            <div className="relative bg-gray-50 rounded-2xl border border-gray-200 focus-within:border-blue-400 focus-within:ring-2 focus-within:ring-blue-100 transition-all">
              <Textarea
                ref={textareaRef}
                value={message}
                onChange={handleInputChange}
                onKeyDown={handleKeyDown}
                placeholder={placeholder}
                className="min-h-[44px] max-h-[120px] resize-none border-0 bg-transparent pr-12 py-3 px-4 focus-visible:ring-0 focus-visible:ring-offset-0"
                rows={1}
              />

              {/* Emoji picker */}
              <Popover>
                <PopoverTrigger asChild>
                  <Button
                    type="button"
                    variant="ghost"
                    size="icon"
                    className="absolute right-2 top-2 h-8 w-8 hover:bg-gray-200"
                  >
                    <Smile className="h-4 w-4 text-gray-500" />
                  </Button>
                </PopoverTrigger>
                <PopoverContent className="w-72 p-3" side="top" align="end">
                  <div className="grid grid-cols-8 gap-1">
                    {emojis.map((emoji, index) => (
                      <Button
                        key={index}
                        variant="ghost"
                        size="sm"
                        className="h-8 w-8 p-0 hover:bg-gray-100 text-lg"
                        onClick={() => handleEmojiSelect(emoji)}
                      >
                        {emoji}
                      </Button>
                    ))}
                  </div>
                </PopoverContent>
              </Popover>
            </div>
          </div>

          {/* Voice recording button */}
          <Tooltip>
            <TooltipTrigger asChild>
              <Button
                type="button"
                variant={isRecording ? "destructive" : "ghost"}
                size="icon"
                className={`shrink-0 h-10 w-10 ${isRecording ? "animate-pulse" : ""
                  }`}
                onClick={handleVoiceRecording}
              >
                <Mic className="h-5 w-5" />
              </Button>
            </TooltipTrigger>
            <TooltipContent>
              {isRecording ? "Stop recording" : "Record voice message"}
            </TooltipContent>
          </Tooltip>

          {/* Send button */}
          <Button
            type="submit"
            size="icon"
            disabled={!message.trim()}
            className={`shrink-0 h-10 w-10 transition-all ${message.trim()
                ? "bg-blue-500 hover:bg-blue-600 text-white"
                : "bg-gray-200 text-gray-400"
              }`}
          >
            <Send className="h-5 w-5" />
          </Button>
        </div>

        {/* Recording indicator */}
        {isRecording && (
          <div className="flex items-center gap-2 text-red-500 text-sm">
            <div className="w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
            Recording voice message...
          </div>
        )}
      </form>

      {/* Hidden file inputs */}
      <input
        ref={fileInputRef}
        type="file"
        className="hidden"
        accept="*/*"
        onChange={(e) => handleFileChange(e, 'file')}
      />
      <input
        ref={imageInputRef}
        type="file"
        className="hidden"
        accept="image/*"
        onChange={(e) => handleFileChange(e, 'image')}
      />
    </div>
  );
};