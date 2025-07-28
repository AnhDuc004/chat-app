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

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (message.trim()) {
      onSendMessage(message.trim());
      setMessage("");
    }
  };

  const handleKeyDown = (e: React.KeyboardEvent) => {
    if (e.key === "Enter" && !e.shiftKey) {
      e.preventDefault();
      handleSubmit(e);
    }
  };

  const handleFileUpload = (type: 'file' | 'image') => {
    const input = type === 'file' ? fileInputRef.current : imageInputRef.current;
    input?.click();
  };

  const handleFileChange = (e: React.ChangeEvent<HTMLInputElement>, type: string) => {
    const file = e.target.files?.[0];
    if (file) {
      // Here you would handle file upload
      console.log(`Uploading ${type}:`, file.name);
    }
  };

  const handleVoiceRecording = () => {
    setIsRecording(!isRecording);
    // Here you would implement voice recording logic
    console.log(isRecording ? "Stopping recording" : "Starting recording");
  };

  const handleVideoCall = () => {
    // Here you would implement video call logic
    console.log("Starting video call");
  };

  const emojis = ["😀", "😃", "😄", "😁", "😊", "😍", "🥰", "😘", "😗", "🤗", "🤔", "😎", "👍", "👎", "❤️", "💯", "🎉", "🔥"];

  const handleEmojiSelect = (emoji: string) => {
    setMessage(prev => prev + emoji);
  };

  return (
    <div className="p-4 border-t border-border bg-card">
      <form onSubmit={handleSubmit} className="space-y-3">
        {/* Main input area */}
        <div className="flex items-end gap-2">
          {/* Attachment menu */}
          <Popover>
            <PopoverTrigger asChild>
              <Button variant="ghost" size="icon" className="shrink-0">
                <Paperclip className="h-4 w-4" />
              </Button>
            </PopoverTrigger>
            <PopoverContent className="w-48 p-2" side="top" align="start">
              <div className="grid grid-cols-2 gap-2">
                <Button
                  variant="ghost"
                  size="sm"
                  className="flex flex-col gap-1 h-auto p-2"
                  onClick={() => handleFileUpload('image')}
                >
                  <Image className="h-4 w-4" />
                  <span className="text-xs">Image</span>
                </Button>
                <Button
                  variant="ghost"
                  size="sm"
                  className="flex flex-col gap-1 h-auto p-2"
                  onClick={() => handleFileUpload('file')}
                >
                  <FileText className="h-4 w-4" />
                  <span className="text-xs">File</span>
                </Button>
                <Button
                  variant="ghost"
                  size="sm"
                  className="flex flex-col gap-1 h-auto p-2"
                  onClick={handleVideoCall}
                >
                  <Video className="h-4 w-4" />
                  <span className="text-xs">Video Call</span>
                </Button>
              </div>
            </PopoverContent>
          </Popover>

          {/* Text input */}
          <div className="flex-1 relative">
            <Textarea
              value={message}
              onChange={(e) => setMessage(e.target.value)}
              onKeyDown={handleKeyDown}
              placeholder={placeholder}
              className="min-h-[40px] max-h-32 resize-none pr-10"
              rows={1}
            />
            
            {/* Emoji picker */}
            <Popover>
              <PopoverTrigger asChild>
                <Button 
                  type="button"
                  variant="ghost" 
                  size="icon" 
                  className="absolute right-1 top-1 h-8 w-8"
                >
                  <Smile className="h-4 w-4" />
                </Button>
              </PopoverTrigger>
              <PopoverContent className="w-64 p-2" side="top" align="end">
                <div className="grid grid-cols-6 gap-1">
                  {emojis.map((emoji, index) => (
                    <Button
                      key={index}
                      variant="ghost"
                      size="sm"
                      className="h-8 w-8 p-0"
                      onClick={() => handleEmojiSelect(emoji)}
                    >
                      {emoji}
                    </Button>
                  ))}
                </div>
              </PopoverContent>
            </Popover>
          </div>

          {/* Voice recording button */}
          <Tooltip>
            <TooltipTrigger asChild>
              <Button
                type="button"
                variant={isRecording ? "destructive" : "ghost"}
                size="icon"
                className="shrink-0"
                onClick={handleVoiceRecording}
              >
                <Mic className="h-4 w-4" />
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
            className="shrink-0"
          >
            <Send className="h-4 w-4" />
          </Button>
        </div>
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