import { useState, useRef } from "react";
import { Send, Paperclip, Smile, Mic, Video, Image, FileText } from "lucide-react";
import { Button } from "@/components/ui/button";
import { Textarea } from "@/components/ui/textarea";
import { Popover, PopoverContent, PopoverTrigger } from "@/components/ui/popover";
import { Tooltip, TooltipContent, TooltipTrigger } from "@/components/ui/tooltip";

interface MessageInputProps {
  onSendMessage: (content: string, file?: File | null, type?: string) => void;
  placeholder?: string;
}

export const MessageInput = ({ onSendMessage, placeholder = "Type a message..." }: MessageInputProps) => {
  const [message, setMessage] = useState("");
  const [isRecording, setIsRecording] = useState(false);
  const fileInputRef = useRef<HTMLInputElement>(null);
  const imageInputRef = useRef<HTMLInputElement>(null);
  const textareaRef = useRef<HTMLTextAreaElement>(null);
  const [pendingFile, setPendingFile] = useState<{ file: File; type: string } | null>(null);
  const [isSubmitting, setIsSubmitting] = useState(false);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();

    // Ngăn submit trùng lặp
    if (isSubmitting) return;

    // Chỉ gửi khi có tin nhắn HOẶC có file đính kèm
    if (!message.trim() && !pendingFile) return;

    setIsSubmitting(true);

    try {
      // Xác định nội dung tin nhắn
      let messageContent = message.trim();
      if (!messageContent && pendingFile) {
        // Nếu chỉ có file mà không có tin nhắn
        messageContent = pendingFile.type === "image" ? "Đã gửi ảnh" : "Đã gửi tệp đính kèm";
      }

      // Gửi message - ChatPage sẽ handle upload
      await onSendMessage(
        messageContent,
        pendingFile?.file || null,
        pendingFile?.type || "text"
      );

      // Reset form sau khi gửi thành công
      setMessage("");
      setPendingFile(null);
      if (textareaRef.current) textareaRef.current.style.height = "auto";

    } catch (error) {
      console.error("Lỗi khi gửi tin nhắn:", error);
    } finally {
      setIsSubmitting(false);
    }
  };

  const handleKeyDown = (e: React.KeyboardEvent) => {
    if (e.key === "Enter" && !e.shiftKey) {
      e.preventDefault();
      e.stopPropagation();

      // Ngăn submit trùng lặp
      if (isSubmitting) return;

      // Chỉ gửi khi nhấn Enter và có nội dung (tin nhắn hoặc file)
      if (message.trim() || pendingFile) {
        handleSubmit(e as any);
      }
    }
  };

  const handleInputChange = (e: React.ChangeEvent<HTMLTextAreaElement>) => {
    setMessage(e.target.value);
    const textarea = e.target;
    textarea.style.height = "auto";
    textarea.style.height = Math.min(textarea.scrollHeight, 120) + "px";
  };

  const handleFileUpload = (type: "file" | "image") => {
    const input = type === "file" ? fileInputRef.current : imageInputRef.current;
    input?.click();
  };

  const handleFileChange = (e: React.ChangeEvent<HTMLInputElement>, inputType: string) => {
    const file = e.target.files?.[0];
    if (!file) return;

    let type = "";
    if (file.type.startsWith("image/")) {
      type = "image";
    } else if (file.type.startsWith("video/")) {
      type = "video";
    } else if (file.type === "application/pdf") {
      type = "pdf";
    } else if (inputType === "emoji") {
      type = "emoji";
    } else {
      // Nếu không phải các loại trên, không gửi lên backend
      alert("Loại file này chưa được hỗ trợ!");
      return;
    }

    setPendingFile({ file, type });
    e.target.value = ""; // reset input file
  };

  const handleVoiceRecording = () => {
    setIsRecording(!isRecording);
  };

  const handleVideoCall = () => {
    console.log("Starting video call");
  };

  // Xóa file đang chờ gửi
  const removePendingFile = () => {
    setPendingFile(null);
  };

  const emojis = ["😀", "😃", "😄", "😁", "😊", "😍", "🥰", "😘", "😗", "🤗", "🤔", "😎", "👍", "👎", "❤️", "💯", "🎉", "🔥", "💪", "👏", "🙌", "✨", "💖", "😂"];

  const handleEmojiSelect = (emoji: string) => {
    setMessage((prev) => prev + emoji);
    textareaRef.current?.focus();
  };

  return (
    <div className="bg-white border-t border-gray-200 p-4 shadow-lg">
      <form onSubmit={handleSubmit} className="space-y-3">
        <div className="flex items-end gap-3">
          <Popover>
            <PopoverTrigger asChild>
              <Button variant="ghost" size="icon" className="shrink-0 h-10 w-10">
                <Paperclip className="h-5 w-5" />
              </Button>
            </PopoverTrigger>
            <PopoverContent className="w-52 p-3" side="top" align="start">
              <div className="grid grid-cols-2 gap-2">
                <Button variant="ghost" size="sm" className="flex flex-col gap-2 h-auto p-3 hover:bg-gray-100" onClick={() => handleFileUpload("image")}>
                  <Image className="h-5 w-5 text-blue-500" />
                  <span className="text-xs font-medium">Image</span>
                </Button>
                <Button variant="ghost" size="sm" className="flex flex-col gap-2 h-auto p-3 hover:bg-gray-100" onClick={() => handleFileUpload("file")}>
                  <FileText className="h-5 w-5 text-green-500" />
                  <span className="text-xs font-medium">File</span>
                </Button>
                <Button variant="ghost" size="sm" className="flex flex-col gap-2 h-auto p-3 hover:bg-gray-100" onClick={handleVideoCall}>
                  <Video className="h-5 w-5 text-purple-500" />
                  <span className="text-xs font-medium">Video Call</span>
                </Button>
                <Button variant="ghost" size="sm" className="flex flex-col gap-2 h-auto p-3 hover:bg-gray-100" onClick={handleVoiceRecording}>
                  <Mic className="h-5 w-5 text-red-500" />
                  <span className="text-xs font-medium">Voice</span>
                </Button>
              </div>
            </PopoverContent>
          </Popover>

          <div className="flex-1 relative">
            <div className="relative bg-gray-50 rounded-2xl border border-gray-200 focus-within:border-blue-400 focus-within:ring-2 focus-within:ring-blue-100 transition-all">
              <Textarea
                ref={textareaRef}
                value={message}
                onChange={handleInputChange}
                onKeyDown={handleKeyDown}
                placeholder={pendingFile ? `Nhắn tin kèm ${pendingFile.type === 'image' ? 'ảnh' : 'file'}...` : placeholder}
                className="min-h-[44px] max-h-[120px] resize-none border-0 bg-transparent pr-12 py-3 px-4 focus-visible:ring-0 focus-visible:ring-offset-0"
                rows={1}
              />
              <Popover>
                <PopoverTrigger asChild>
                  <Button type="button" variant="ghost" size="icon" className="absolute right-2 top-2 h-8 w-8 hover:bg-gray-200">
                    <Smile className="h-4 w-4 text-gray-500" />
                  </Button>
                </PopoverTrigger>
                <PopoverContent className="w-72 p-3" side="top" align="end">
                  <div className="grid grid-cols-8 gap-1">
                    {emojis.map((emoji, index) => (
                      <Button key={index} variant="ghost" size="sm" className="h-8 w-8 p-0 hover:bg-gray-100 text-lg" onClick={() => handleEmojiSelect(emoji)}>
                        {emoji}
                      </Button>
                    ))}
                  </div>
                </PopoverContent>
              </Popover>
            </div>

            {/* File preview */}
            {pendingFile && (
              <div className="mt-2 p-3 bg-blue-50 rounded-lg border border-blue-200">
                <div className="flex items-center gap-3">
                  {pendingFile.type === "image" ? (
                    <img
                      src={URL.createObjectURL(pendingFile.file)}
                      alt="Preview"
                      className="w-16 h-16 object-cover rounded border"
                    />
                  ) : (
                    <div className="flex items-center text-sm text-gray-700">
                      <FileText className="h-5 w-5 mr-2 text-blue-500" />
                      <span className="font-medium">{pendingFile.file.name}</span>
                    </div>
                  )}

                  <div className="flex-1">
                    <p className="text-sm text-gray-600">
                      {pendingFile.type === "image" ? "Ảnh đã sẵn sàng" : "File đã sẵn sàng"}
                    </p>
                    <p className="text-xs text-gray-500">
                      Nhấn Enter để gửi {pendingFile.type === "image" ? "ảnh" : "file"}
                    </p>
                  </div>

                  <Button
                    size="sm"
                    variant="ghost"
                    onClick={removePendingFile}
                    className="h-8 w-8 p-0 hover:bg-red-100 text-red-500"
                  >
                    ×
                  </Button>
                </div>
              </div>
            )}
          </div>

          <Tooltip>
            <TooltipTrigger asChild>
              <Button
                type="button"
                variant={isRecording ? "destructive" : "ghost"}
                size="icon"
                className={`shrink-0 h-10 w-10 ${isRecording ? "animate-pulse" : ""}`}
                onClick={handleVoiceRecording}
              >
                <Mic className="h-5 w-5" />
              </Button>
            </TooltipTrigger>
            <TooltipContent>{isRecording ? "Stop recording" : "Record voice message"}</TooltipContent>
          </Tooltip>

          <Button
            type="submit"
            size="icon"
            disabled={(!message.trim() && !pendingFile) || isSubmitting}
            className={`shrink-0 h-10 w-10 transition-all ${(message.trim() || pendingFile) && !isSubmitting
              ? "bg-blue-500 hover:bg-blue-600 text-white"
              : "bg-gray-200 text-gray-400"
              }`}
          >
            {isSubmitting ? (
              <div className="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin" />
            ) : (
              <Send className="h-5 w-5" />
            )}
          </Button>
        </div>

        {isSubmitting && (
          <div className="flex items-center gap-2 text-blue-500 text-sm">
            <div className="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></div>
            Đang gửi tin nhắn...
          </div>
        )}

        {isRecording && (
          <div className="flex items-center gap-2 text-red-500 text-sm">
            <div className="w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
            Recording voice message...
          </div>
        )}
      </form>

      <input ref={fileInputRef} type="file" className="hidden" accept="*/*" onChange={(e) => handleFileChange(e, "file")} />
      <input ref={imageInputRef} type="file" className="hidden" accept="image/*" onChange={(e) => handleFileChange(e, "image")} />
    </div>
  );
};